import { RouterProvider } from 'react-router-dom'
import { SavedProvider } from './context/SavedContext'
import router from './router'
import AdminApp from './AdminApp'

export default function App() {
  return (
    <SavedProvider>
      <RouterProvider router={router} />
    </SavedProvider>
  )
}