import { Link, useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'

function Navbar() {
  const { user, logout } = useAuth()
  const navigate = useNavigate()

  const handleLogout = async () => {
    await logout()
    navigate('/login')
  }

  return (
    <nav style={{
      display: 'flex',
      justifyContent: 'space-between',
      alignItems: 'center',
      padding: '12px 24px',
      backgroundColor: '#1e3a5f',
      color: 'white'
    }}>
      <div style={{ display: 'flex', gap: 24 }}>
        <span style={{ fontWeight: 'bold', fontSize: 18 }}>🏨 Hôtel Riviera</span>
        <Link to="/" style={{ color: 'white', textDecoration: 'none' }}>Dashboard</Link>
        <Link to="/chambres" style={{ color: 'white', textDecoration: 'none' }}>Chambres</Link>
        <Link to="/clients" style={{ color: 'white', textDecoration: 'none' }}>Clients</Link>
        <Link to="/reservations" style={{ color: 'white', textDecoration: 'none' }}>Réservations</Link>
      </div>

      <div style={{ display: 'flex', alignItems: 'center', gap: 16 }}>
        <span>{user?.prenom} {user?.nom} — {user?.role}</span>
        <button
          onClick={handleLogout}
          style={{
            padding: '6px 14px',
            backgroundColor: '#ef4444',
            color: 'white',
            border: 'none',
            borderRadius: 4,
            cursor: 'pointer'
          }}
        >
          Déconnexion
        </button>
      </div>
    </nav>
  )
}

export default Navbar