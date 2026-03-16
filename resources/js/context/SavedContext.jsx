import { createContext, useContext, useState, useEffect } from 'react'

const SavedContext = createContext(null)

export function SavedProvider({ children }) {
  const [saved, setSaved] = useState(() => {
    try {
      return JSON.parse(localStorage.getItem('nove_saved')) || []
    } catch { return [] }
  })

  useEffect(() => {
    localStorage.setItem('nove_saved', JSON.stringify(saved))
  }, [saved])

  const toggleSave = (project) => {
    setSaved(prev =>
      prev.find(p => p.id === project.id)
        ? prev.filter(p => p.id !== project.id)
        : [...prev, project]
    )
  }

  const isSaved = (id) => saved.some(p => p.id === id)

  const removeSaved = (id) => setSaved(prev => prev.filter(p => p.id !== id))

  const clearSaved = () => setSaved([])

  return (
    <SavedContext.Provider value={{ saved, toggleSave, isSaved, removeSaved, clearSaved }}>
      {children}
    </SavedContext.Provider>
  )
}

export const useSaved = () => {
  const ctx = useContext(SavedContext)
  if (!ctx) throw new Error('useSaved must be used within SavedProvider')
  return ctx
}
