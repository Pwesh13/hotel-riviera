import { useState, useEffect } from 'react'
import Navbar from '../components/Navbar'

const API_URL = import.meta.env.VITE_API_URL

function Chambres() {
  const [chambres, setChambres] = useState([])
  const [erreur, setErreur] = useState('')
  const [filtre, setFiltre] = useState('')

  useEffect(() => {
    fetch(`${API_URL}/chambres`, {
      credentials: 'include'
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) setChambres(data.data)
        else setErreur(data.message)
      })
      .catch(() => setErreur('Erreur serveur'))
  }, [])

  const couleurStatut = (statut) => {
    if (statut === 'disponible') return '#22c55e'
    if (statut === 'occupee') return '#ef4444'
    return '#f59e0b'
  }

  const chambresFiltrees = filtre
    ? chambres.filter(c => c.statut === filtre)
    : chambres

  if (erreur) return <div>{erreur}</div>

  return (
    <div>
      <Navbar />
      <div style={{ padding: 24 }}>
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
          <h1>Chambres ({chambresFiltrees.length})</h1>
          <select
            value={filtre}
            onChange={e => setFiltre(e.target.value)}
            style={{ padding: '8px 12px', borderRadius: 4, border: '1px solid #ddd' }}
          >
            <option value="">Toutes</option>
            <option value="disponible">Disponibles</option>
            <option value="occupee">Occupées</option>
            <option value="maintenance">Maintenance</option>
          </select>
        </div>

        <table style={{ width: '100%', borderCollapse: 'collapse', marginTop: 24 }}>
          <thead>
            <tr style={{ backgroundColor: '#f1f5f9' }}>
              <th style={{ padding: 10, textAlign: 'left' }}>Numéro</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Étage</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Type</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Capacité</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Prix/nuit</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Équipements</th>
              <th style={{ padding: 10, textAlign: 'left' }}>Statut</th>
            </tr>
          </thead>
          <tbody>
            {chambresFiltrees.map(c => (
              <tr key={c.id_chambre} style={{ borderBottom: '1px solid #e2e8f0' }}>
                <td style={{ padding: 10 }}>#{c.numero}</td>
                <td style={{ padding: 10 }}>{c.etage}</td>
                <td style={{ padding: 10 }}>{c.nom_type}</td>
                <td style={{ padding: 10 }}>{c.capacite} pers.</td>
                <td style={{ padding: 10 }}>{c.prix_base}€</td>
                <td style={{ padding: 10, fontSize: 13 }}>
                  {c.equipements.map(e => e.nom_equipement).join(', ')}
                </td>
                <td style={{ padding: 10 }}>
                  <span style={{
                    backgroundColor: couleurStatut(c.statut),
                    color: 'white',
                    padding: '4px 10px',
                    borderRadius: 12,
                    fontSize: 13
                  }}>
                    {c.statut}
                  </span>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}

export default Chambres