import { useState, useEffect } from 'react'
import Navbar from '../components/Navbar'

function Dashboard() {
  const [stats, setStats] = useState(null)
  const [erreur, setErreur] = useState('')

  useEffect(() => {
    fetch('http://localhost/AP-HOTEL/api/dashboard', {
      credentials: 'include'
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) setStats(data.data)
        else setErreur(data.message)
      })
      .catch(() => setErreur('Erreur serveur'))
  }, [])

  if (erreur) return <div>{erreur}</div>
  if (!stats) return <div>Chargement...</div>

  return (
    <div>
      <Navbar />
      <div style={{ padding: 24 }}>
        <h1>Tableau de bord</h1>
        <p>Aujourd'hui — {stats.date}</p>

        {/* Statut des chambres */}
        <div style={{ display: 'flex', gap: 16, marginTop: 24 }}>
          <div style={{ padding: 24, backgroundColor: '#22c55e', color: 'white', borderRadius: 8, flex: 1 }}>
            <h2>{stats.chambres.disponible}</h2>
            <p>Chambres disponibles</p>
          </div>
          <div style={{ padding: 24, backgroundColor: '#ef4444', color: 'white', borderRadius: 8, flex: 1 }}>
            <h2>{stats.chambres.occupee}</h2>
            <p>Chambres occupées</p>
          </div>
          <div style={{ padding: 24, backgroundColor: '#f59e0b', color: 'white', borderRadius: 8, flex: 1 }}>
            <h2>{stats.chambres.maintenance}</h2>
            <p>En maintenance</p>
          </div>
          <div style={{ padding: 24, backgroundColor: '#2563eb', color: 'white', borderRadius: 8, flex: 1 }}>
            <h2>{stats.taux_occupation_mois}%</h2>
            <p>Taux d'occupation</p>
          </div>
        </div>

        {/* Arrivées du jour */}
        <h2 style={{ marginTop: 32 }}>Arrivées aujourd'hui ({stats.arrivees_aujourdhui.length})</h2>
        {stats.arrivees_aujourdhui.length === 0 ? (
          <p>Aucune arrivée aujourd'hui.</p>
        ) : (
          <table style={{ width: '100%', borderCollapse: 'collapse' }}>
            <thead>
              <tr style={{ backgroundColor: '#f1f5f9' }}>
                <th style={{ padding: 10, textAlign: 'left' }}>Client</th>
                <th style={{ padding: 10, textAlign: 'left' }}>Chambre</th>
                <th style={{ padding: 10, textAlign: 'left' }}>Type</th>
                <th style={{ padding: 10, textAlign: 'left' }}>Nuits</th>
                <th style={{ padding: 10, textAlign: 'left' }}>État</th>
              </tr>
            </thead>
            <tbody>
              {stats.arrivees_aujourdhui.map(r => (
                <tr key={r.id_reservation} style={{ borderBottom: '1px solid #e2e8f0' }}>
                  <td style={{ padding: 10 }}>{r.client_prenom} {r.client_nom}</td>
                  <td style={{ padding: 10 }}>#{r.numero_chambre}</td>
                  <td style={{ padding: 10 }}>{r.nom_type}</td>
                  <td style={{ padding: 10 }}>{r.nb_nuits}</td>
                  <td style={{ padding: 10 }}>{r.etat}</td>
                </tr>
              ))}
            </tbody>
          </table>
        )}

        {/* Réservations à venir */}
        <h2 style={{ marginTop: 32 }}>Réservations à venir (7 jours)</h2>
        {stats.reservations_a_venir.length === 0 ? (
          <p>Aucune réservation à venir.</p>
        ) : (
          <table style={{ width: '100%', borderCollapse: 'collapse' }}>
            <thead>
              <tr style={{ backgroundColor: '#f1f5f9' }}>
                <th style={{ padding: 10, textAlign: 'left' }}>Client</th>
                <th style={{ padding: 10, textAlign: 'left' }}>Chambre</th>
                <th style={{ padding: 10, textAlign: 'left' }}>Arrivée</th>
                <th style={{ padding: 10, textAlign: 'left' }}>Départ</th>
                <th style={{ padding: 10, textAlign: 'left' }}>Prix</th>
              </tr>
            </thead>
            <tbody>
              {stats.reservations_a_venir.map(r => (
                <tr key={r.id_reservation} style={{ borderBottom: '1px solid #e2e8f0' }}>
                  <td style={{ padding: 10 }}>{r.client_prenom} {r.client_nom}</td>
                  <td style={{ padding: 10 }}>#{r.numero_chambre}</td>
                  <td style={{ padding: 10 }}>{r.date_debut}</td>
                  <td style={{ padding: 10 }}>{r.date_fin}</td>
                  <td style={{ padding: 10 }}>{r.prix_total}€</td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>
    </div>
  )
}

export default Dashboard