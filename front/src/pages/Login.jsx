const handleSubmit = async (e) => {
    e.preventDefault()
    setErreur('')
    setChargement(true)

    try {
      const res = await fetch(`${API_URL}/auth/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ login, mdp })
      })

      const data = await res.json()

      if (data.success) {
        connecter(data.data, data.token)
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