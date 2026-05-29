import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'

const API_URL = import.meta.env.VITE_API_URL

function Login() {
  const [login, setLogin] = useState('')
  const [mdp, setMdp] = useState('')
  const [erreur, setErreur] = useState('')
  const [chargement, setChargement] = useState(false)

  const { login: connecter } = useAuth()
  const navigate = useNavigate()

  const handleSubmit = async (e) => {
    e.preventDefault()
    setErreur('')
    setChargement(true)

    try {
      const res = await fetch(`${API_URL}/auth/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ login, mdp })
      })

      const data = await res.json()

      if (data.success) {
        connecter(data.data)
        navigate('/')
      } else {
        setErreur(data.message)
      }
    } catch (err) {
      setErreur('Erreur de connexion au serveur.')
    } finally {
      setChargement(false)
    }
  }

  return (
    <div style={{ display: 'flex', justifyContent: 'center', alignItems: 'center', height: '100vh' }}>
      <div style={{ width: 350, padding: 32, border: '1px solid #ddd', borderRadius: 8 }}>
        <h2 style={{ marginBottom: 24, textAlign: 'center' }}>Hôtel Riviera</h2>

        {erreur && (
          <p style={{ color: 'red', marginBottom: 16 }}>{erreur}</p>
        )}

        <form onSubmit={handleSubmit}>
          <div style={{ marginBottom: 16 }}>
            <label>Login</label>
            <input
              type="text"
              value={login}
              onChange={e => setLogin(e.target.value)}
              style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }}
            />
          </div>

          <div style={{ marginBottom: 24 }}>
            <label>Mot de passe</label>
            <input
              type="password"
              value={mdp}
              onChange={e => setMdp(e.target.value)}
              style={{ display: 'block', width: '100%', padding: 8, marginTop: 4 }}
            />
          </div>

          <button
            type="submit"
            disabled={chargement}
            style={{ width: '100%', padding: 10, backgroundColor: '#2563eb', color: 'white', border: 'none', borderRadius: 4, cursor: 'pointer' }}
          >
            {chargement ? 'Connexion...' : 'Se connecter'}
          </button>
        </form>
      </div>
    </div>
  )
}

export default Login