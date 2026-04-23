import { useState, useEffect } from 'react'
import axios from 'axios'

const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000'

function App() {
  const [health, setHealth] = useState(null)

  useEffect(() => {
    axios.get(`${API_URL}/api/health`)
      .then(res => setHealth(res.data))
      .catch(err => setHealth({ status: 'error', message: err.message }))
  }, [])

  return (
    <div style={{ padding: '2rem', fontFamily: 'sans-serif' }}>
      <h1>💰 ExpenseTracker</h1>
      <p>Application de suivi des dépenses personnelles</p>
      
      <div style={{ marginTop: '2rem', padding: '1rem', background: '#f5f5f5', borderRadius: '8px' }}>
        <h3>État du backend :</h3>
        {health ? (
          <pre>{JSON.stringify(health, null, 2)}</pre>
        ) : (
          <p>Chargement...</p>
        )}
      </div>

      <div style={{ marginTop: '2rem' }}>
        <h3>Modules en cours de développement :</h3>
        <ul>
          <li>🔐 <b>Auth & Profils</b> (Dev 1)</li>
          <li>💳 <b>Transactions</b> (Dev 2)</li>
          <li>📊 <b>Budgets</b> (Dev 3)</li>
          <li>📈 <b>Dashboard & Stats</b> (Dev 4)</li>
        </ul>
      </div>
    </div>
  )
}

export default App
