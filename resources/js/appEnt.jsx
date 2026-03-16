import React from 'react'
import { createRoot } from 'react-dom/client'
import App from './App'
import AdminApp from './AdminApp'
import '../css/app.css'

const isAdmin = window.location.pathname.startsWith('/admin')

createRoot(document.getElementById('app')).render(
    <React.StrictMode>
        {isAdmin ? <AdminApp /> : <App />}
    </React.StrictMode>
)