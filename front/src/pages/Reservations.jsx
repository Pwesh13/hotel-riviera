import { useState, useEffect } from 'react'
import Navbar from '../components/Navbar'

function Reservations() {
  const [reservations, setReservations] = useState([])
  const [clients, setClients] = useState([])
  const [chambres, setChambres] = useState([])
  const [erreur, setErreur] = useState('')
  const [showForm, setShowForm] = useState(false)
  const [formErreur, setFormErreur] = useState('')
  const [formSucces, setFormSucces] = useState('')
  const [filtreEtat, setFiltreEtat] = useState('')
  const [modeClient, setModeClient] = useState('existant') // 'existant' ou 'nouveau'
  const [nouveauClient, setNouveauClient] = useState({ nom: '', prenom: '', email: '', telephone: '' })
  const [form, setForm] = useState({
    id_client: '',
    id_chambre: '',
    date_debut: '',
    date_fin: '',
    commentaire: ''
  })

  const chargerReservations = () => {
    const url = filtreEtat
      ? `http://localhost/AP-HOTEL/api/reservations?etat=${filtreEtat}`
      : 'http://localhost/AP-HOTEL/api/reservations'

    fetch(url, { credentials: 'include' })
      .then(res => res.json())
      .then(data => {
        if (data.success) setReservations(data.data)
        else setErreur(data.message)
      })
      .catch(() => setErreur('Erreur serveur'))
  }

  const chargerClients = () => {
    fetch('http://localhost/AP-HOTEL/api/clients', { credentials: 'include' })
      .then(res => res.json())
      .then(data => { if (data.success) setClients(data.data) })
  }

  useEffect(() => {
    chargerReservations()
  }, [filtreEtat])

  useEffect(() => {
    chargerClients()
    fetch('http://localhost/AP-HOTEL/api/chambres?statut=disponible', { credentials: 'include' })
      .then(res => res.json())
      .then(data => { if (data.success) setChambres(data.data) })
  }, [])

  const handleSubmit = async (e) => {
    e.preventDefault()
    setFormErreur('')
    setFormSucces('')

    let id_client = form.id_client

    // Si nouveau client, on le crée d'abord
    if (modeClient === 'nouveau') {
      const resClient = await fetch('http://localhost/AP-HOTEL/api/clients', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify(nouveauClient)
      })
      const dataClient = await resClient.json()

      if (!dataClient.success) {
        setFormErreur('Erreur client : ' + dataClient.message)
        return
      }

      id_client = dataClient.data.id_client
      chargerClients() // on recharge la liste
    }

    // Ensuite on crée la réservation
    const res = await fetch('http://localhost/AP-HOTEL/api/reservations', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'include',
      body: JSON.stringify({ ...form, id_client })
    })

    const data = await res.json()

    if (data.success) {
      setFormSucces(`Réservation créée — ${data.data.nb_nuits} nuits — ${data.data.prix_total}€`)
      setForm({ id_client: '', id_chambre: '', date_debut: '', date_fin: '', commentaire: '' })
      setNouveauClient({ nom: '', prenom: '', email: '', telephone: '' })
      setModeClient('existant')
      setShowForm(false)
      chargerReservations()
    } else {
      setFormErreur(data.message)
    }
  }

  const changerEtat = async (id, etat) => {
    const res = await fetch(`http://localhost/AP-HOTEL/api/reservations/${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'include',
      body: JSON.stringify({ etat })
    })
    const data = await res.json()
    if (data.success) chargerReservations()
    else alert(data.message)
  }

  const couleurEtat = (etat) => {
    if (etat === 'confirmee') return '#22c55e'
    if (etat === 'annulee')   return '#ef4444'
    if (etat === 'terminee')  return '#6b7280'
    return '#f59e0b'
  }

  if (erreur) return <div>{erreur}</div>

  return (
    <div>
      <Navbar />
      <div style={{ padding: 24 }}>
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
          <h1>Réservations ({reservations.length})</h1>
          <div style={{ display: 'flex', gap: 12 }}>
            <select
              value={filtreEtat}
              onChange={e => setFiltreEtat(e.target.value)}
              style={{ padding: '8px 12px', borderRadius: 4, border: '1px solid #ddd' }}
            >
              <option value="">Tous les états</option>
              <option value="en_attente">En attente</option>
              <option value="confirmee">Confirmée</option>
              <option value="annulee">Annulée</option>
              <option value="terminee">Terminée</option>
            </select>
            <button
              onClick={() => setShowForm(!showForm)}
              style={{ padding: '8px 16px', backgroundColor: '#2563eb', color: 'white', border: 'none', borderRadius: 4, cursor: 'pointer' }}
            >
              {showForm ? 'Annuler' : '+ Nouvelle réservation'}
            </button>
          </div>
        </div>

        {/* Formulaire */}
        {showForm && (
          <div style={{ backgroundColor: '#f8fafc', border: '1px solid #e2e8f0', borderRadius: 8, padding: 24, marginTop: 16 }}>
            <h2 style={{ marginBottom: 16 }}>Nouvelle réservation</h2>
            {formErreur && <p style={{ color: 'red' }}>{formErreur}</p>}
            {formSucces && <p style={{ color: 'green' }}>{formSucces}</p>}

            {/* Toggle client existant / nouveau */}
            <div style={{ display: 'flex', gap: 0, marginBottom: 20, border: '1px solid #ddd', borderRadius: 6, overflow: 'hidden', width: 'fit-content' }}>
              <button
                type="button"
                onClick={() => setModeClient('existant')}
                style={{
                  padding: '8px 20px', border: 'none', cursor: 'pointer',
                  backgroundColor: modeClient === 'existant' ? '#2563eb' : 'white',
                  color: modeClient === 'existant' ? 'white' : '#333'
                }}
              >
                Client existant
              </button>
              <button
                type="button"
                onClick={() => setModeClient('nouveau')}
                style={{
                  padding: '8px 20px', border: 'none', cursor: 'pointer',
                  backgroundColor: modeClient === 'nouveau' ? '#2563eb' : 'white',
                  color: modeClient === 'nouveau' ? 'white' : '#333'
                }}
              >
                Nouveau client
              </button>
            </div>

            <form onSubmit={handleSubmit}>
              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 16 }}>

                {/* Client existant */}
                {modeClient === 'existant' && (
                  <div style={{ gridColumn: '1 / -1' }}>
                    <label>Client *</label>
                    <select
                      value={form.id_client}
                      onChange={e => setForm({ ...form, id_client: e.target.value })}
                      style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }}
                    >
                      <option value="">-- Sélectionner un client --</option>
                      {clients.map(c => (
                        <option key={c.id_client} value={c.id_client}>
                          {c.prenom} {c.nom} — {c.email}
                        </option>
                      ))}
                    </select>
                  </div>
                )}

                {/* Nouveau client */}
                {modeClient === 'nouveau' && (
                  <>
                    <div>
                      <label>Nom *</label>
                      <input value={nouveauClient.nom}
                        onChange={e => setNouveauClient({ ...nouveauClient, nom: e.target.value })}
                        style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                    </div>
                    <div>
                      <label>Prénom *</label>
                      <input value={nouveauClient.prenom}
                        onChange={e => setNouveauClient({ ...nouveauClient, prenom: e.target.value })}
                        style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                    </div>
                    <div>
                      <label>Email *</label>
                      <input type="email" value={nouveauClient.email}
                        onChange={e => setNouveauClient({ ...nouveauClient, email: e.target.value })}
                        style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                    </div>
                    <div>
                      <label>Téléphone</label>
                      <input value={nouveauClient.telephone}
                        onChange={e => setNouveauClient({ ...nouveauClient, telephone: e.target.value })}
                        style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                    </div>
                  </>
                )}

                {/* Chambre */}
                <div>
                  <label>Chambre *</label>
                  <select
                    value={form.id_chambre}
                    onChange={e => setForm({ ...form, id_chambre: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }}
                  >
                    <option value="">-- Sélectionner --</option>
                    {chambres.map(c => (
                      <option key={c.id_chambre} value={c.id_chambre}>
                        #{c.numero} — {c.nom_type} — {c.prix_base}€/nuit
                      </option>
                    ))}
                  </select>
                </div>

                {/* Dates */}
                <div>
                  <label>Date d'arrivée *</label>
                  <input type="date" value={form.date_debut}
                    onChange={e => setForm({ ...form, date_debut: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                </div>
                <div>
                  <label>Date de départ *</label>
                  <input type="date" value={form.date_fin}
                    onChange={e => setForm({ ...form, date_fin: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                </div>

                {/* Commentaire */}
                <div style={{ gridColumn: '1 / -1' }}>
                  <label>Commentaire</label>
                  <textarea value={form.commentaire}
                    onChange={e => setForm({ ...form, commentaire: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4, height: 80 }} />
                </div>
              </div>

              <button type="submit"
                style={{ marginTop: 16, padding: '8px 20px', backgroundColor: '#22c55e', color: 'white', border: 'none', borderRadius: 4, cursor: 'pointer' }}>
                Créer la réservation
              </button>
            </form>
          </div>
        )}

        {/* Tableau */}
        <table style={{ width: '100%', borderCollapse: 'collapse', marginTop: 24 }}>
          <thead>
            <tr style={{ backgroundColor: '#f1f5f9' }}>
              <th style={{ padding: 10, textAlign: 'left' }}>N°</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Client</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Chambre</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Arrivée</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Départ</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Nuits</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Prix</th>
              <th style={{ padding: 10, textAlign: 'left' }}>État</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Actions</th>
            </tr>
          </thead>
          <tbody>
            {reservations.map(r => (
              <tr key={r.id_reservation} style={{ borderBottom: '1px solid #e2e8f0' }}>
                <td style={{ padding: 10 }}>#{r.id_reservation}</td>
                <td style={{ padding: 10 }}>{r.client_prenom} {r.client_nom}</td>
                <td style={{ padding: 10 }}>#{r.numero_chambre} {r.nom_type}</td>
                <td style={{ padding: 10 }}>{r.date_debut}</td>
                <td style={{ padding: 10 }}>{r.date_fin}</td>
                <td style={{ padding: 10 }}>{r.nb_nuits}</td>
                <td style={{ padding: 10 }}>{r.prix_total}€</td>
                <td style={{ padding: 10 }}>
                  <span style={{
                    backgroundColor: couleurEtat(r.etat),
                    color: 'white',
                    padding: '4px 10px',
                    borderRadius: 12,
                    fontSize: 13
                  }}>
                    {r.etat.replace('_', ' ')}
                  </span>
                </td>
                <td style={{ padding: 10, display: 'flex', gap: 6 }}>
                  {r.etat === 'en_attente' && (
                    <button onClick={() => changerEtat(r.id_reservation, 'confirmee')}
                      style={{ padding: '4px 10px', backgroundColor: '#22c55e', color: 'white', border: 'none', borderRadius: 4, cursor: 'pointer', fontSize: 13 }}>
                      Confirmer
                    </button>
                  )}
                  {(r.etat === 'en_attente' || r.etat === 'confirmee') && (
                    <button onClick={() => changerEtat(r.id_reservation, 'annulee')}
                      style={{ padding: '4px 10px', backgroundColor: '#ef4444', color: 'white', border: 'none', borderRadius: 4, cursor: 'pointer', fontSize: 13 }}>
                      Annuler
                    </button>
                  )}
                  {r.etat === 'confirmee' && (
                    <button onClick={() => changerEtat(r.id_reservation, 'terminee')}
                      style={{ padding: '4px 10px', backgroundColor: '#6b7280', color: 'white', border: 'none', borderRadius: 4, cursor: 'pointer', fontSize: 13 }}>
                      Terminer
                    </button>
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}

export default Reservations