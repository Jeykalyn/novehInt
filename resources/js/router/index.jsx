import { createBrowserRouter } from 'react-router-dom'
import Layout from '../components/common/Layout'
import Landing from '../pages/public/Landing'
import Portfolio from '../pages/public/Portfolio'
import Services from '../pages/public/Services'
import About from '../pages/public/About'
import Contact from '../pages/public/Contact'

const router = createBrowserRouter([
  {
    path: '/',
    element: <Layout />,
    children: [
      { index: true, element: <Landing /> },
      { path: 'portfolio', element: <Portfolio /> },
      { path: 'services', element: <Services /> },
      { path: 'about', element: <About /> },
      { path: 'contact', element: <Contact /> },
    ],
  },

  { path: '/admin/login', element: <AdminLogin /> },
  {
    path: '/admin',
    element: <AdminLayout />,
    children: [
      { index: true, element: <AdminDashboard /> },
      { path: 'portfolio', element: <AdminPortfolio /> },
      { path: 'inquiries', element: <AdminInquiries /> },
      { path: 'services', element: <AdminServices /> },
      { path: 'homepage', element: <AdminHomepage /> },
      { path: 'bookings', element: <AdminBookings /> },
      { path: 'scheduler', element: <AdminScheduler /> },
    ],
  },

])

export default router