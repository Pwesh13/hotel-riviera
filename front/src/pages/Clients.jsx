import { useState, useEffect } from 'react'
import Navbar from '../components/Navbar'

function Clients() {
  const [clients, setClients] = useState([])
  const [erreur, setErreur] = useState('')
  const [recherche, setRecherche] = useState('')
  const [showForm, setShowForm] = useState(false)
  const [form, setForm] = useState({ nom: '', prenom: '', email: '', telephone: '', adresse: '' })
  const [formErreur, setFormErreur] = useState('')
  const [formSucces, setFormSucces] = useState('')

  const chargerClients = () => {
    const url = recherche
      ? `http://localhost/AP-HOTEL/api/clients?search=${recherche}`
      : 'http://localhost/AP-HOTEL/api/clients'

    fetch(url, { credentials: 'include' })
      .then(res => res.json())
      .then(data => {
        if (data.success) setClients(data.data)
        else setErreur(data.message)
      })
      .catch(() => setErreur('Erreur serveur'))
  }

  useEffect(() => {
    chargerClients()
  }, [recherche])

  const handleSubmit = async (e) => {
    e.preventDefault()
    setFormErreur('')
    setFormSucces('')

    const res = await fetch('http://localhost/AP-HOTEL/api/clients', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'include',
      body: JSON.stringify(form)
    })

    const data = await res.json()

    if (data.success) {
      setFormSucces('Client créé avec succès.')
      setForm({ nom: '', prenom: '', email: '', telephone: '', adresse: '' })
      setShowForm(false)
      chargerClients()
    } else {
      setFormErreur(data.message)
    }
  }

  if (erreur) return <div>{erreur}</div>

  return (
    <div>
      <Navbar />
      <div style={{ padding: 24 }}>
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
          <h1>Clients ({clients.length})</h1>
          <button
            onClick={() => setShowForm(!showForm)}
            style={{ padding: '8px 16px', backgroundColor: '#2563eb', color: 'white', border: 'none', borderRadius: 4, cursor: 'pointer' }}
          >
            {showForm ? 'Annuler' : '+ Nouveau client'}
          </button>
        </div>

        {/* Formulaire création */}
        {showForm && (
          <div style={{ backgroundColor: '#f8fafc', border: '1px solid #e2e8f0', borderRadius: 8, padding: 24, marginTop: 16 }}>
            <h2 style={{ marginBottom: 16 }}>Nouveau client</h2>
            {formErreur && <p style={{ color: 'red' }}>{formErreur}</p>}
            {formSucces && <p style={{ color: 'green' }}>{formSucces}</p>}
            <form onSubmit={handleSubmit}>
              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 16 }}>
                <div>
                  <label>Nom *</label>
                  <input value={form.nom} onChange={e => setForm({ ...form, nom: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                </div>
                <div>
                  <label>Prénom *</label>
                  <input value={form.prenom} onChange={e => setForm({ ...form, prenom: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                </div>
                <div>
                  <label>Email *</label>
                  <input type="email" value={form.email} onChange={e => setForm({ ...form, email: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                </div>
                <div>
                  <label>Téléphone</label>
                  <input value={form.telephone} onChange={e => setForm({ ...form, telephone: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                </div>
                <div style={{ gridColumn: '1 / -1' }}>
                  <label>Adresse</label>
                  <input value={form.adresse} onChange={e => setForm({ ...form, adresse: e.target.value })}
                    style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }} />
                </div>
              </div>
              <button type="submit"
                style={{ marginTop: 16, padding: '8px 20px', backgroundColor: '#22c55e', color: 'white', border: 'none', borderRadius: 4, cursor: 'pointer' }}>
                Créer le client
              </button>
            </form>
          </div>
        )}

        {/* Barre de recherche */}
        <input
          type="text"
          placeholder="Rechercher par nom, prénom ou email..."
          value={recherche}
          onChange={e => setRecherche(e.target.value)}
          style={{ width: '100%', padding: 10, marginTop: 24, marginBottom: 16, border: '1px solid #ddd', borderRadius: 4 }}
        />

        {/* Tableau */}
        <table style={{ width: '100%', borderCollapse: 'collapse' }}>
          <thead>
            <tr style={{ backgroundColor: '#f1f5f9' }}>
              <th style={{ padding: 10, textAlign: 'left' }}>Nom</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Prénom</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Email</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Téléphone</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Depuis</th>
            </tr>
          </thead>
          <tbody>
            {clients.map(c => (
              <tr key={c.id_client} style={{ borderBottom: '1px solid #e2e8f0' }}>
                <td style={{ padding: 10 }}>{c.nom}</td>
                <td style={{ padding: 10 }}>{c.prenom}</td>
                <td style={{ padding: 10 }}>{c.email}</td>
                <td style={{ padding: 10 }}>{c.telephone || '—'}</td>
                <td style={{ padding: 10 }}>{c.date_creation?.split('T')[0] ?? c.date_creation}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}

export default Clients