import api from './api'

export const sendContactForm = async ({ name, email, message, savedProjects }) => {
  const response = await api.post('/contact', {
    name,
    email,
    message,
    saved_projects: savedProjects,
  })
  return response.data
}
