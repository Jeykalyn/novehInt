import { useState } from 'react'
import Footer from '../../components/common/Footer'
import ProjectCard from '../../components/ui/ProjectCard'
import { PROJECTS } from '../../utils/data'

export default function Portfolio() {
  const [filter, setFilter] = useState('All')
  const categories = ['All', 'Residential', 'Bedroom', 'Kitchen', 'Commercial', 'Hospitality']

  const filtered = filter === 'All'
    ? PROJECTS
    : PROJECTS.filter(p => p.category === filter)

  return (
    <div>
      <div style={{ padding: '52px 32px' }}>
        <div style={{ fontSize: 10, letterSpacing: '.18em', textTransform: 'uppercase', color: 'var(--accent1)', marginBottom: 8, fontWeight: 500 }}>Our Work</div>
        <h1 style={{ fontFamily: 'var(--font-serif)', fontSize: 34, fontWeight: 300, color: 'var(--dark)', marginBottom: 8 }}>Portfolio</h1>
        <p style={{ fontSize: 13, color: 'var(--text-muted)', maxWidth: 480, marginBottom: 28, lineHeight: 1.8 }}>
          Save the projects that resonate with you — your selections help Annette understand your style before your consultation.
        </p>

        {/* Filter pills */}
        <div style={{ display: 'flex', gap: 8, marginBottom: 32, flexWrap: 'wrap' }}>
          {categories.map(cat => (
            <button
              key={cat}
              onClick={() => setFilter(cat)}
              style={{
                background: filter === cat ? 'var(--accent2)' : 'none',
                border: '1px solid var(--accent1)',
                color: filter === cat ? 'white' : 'var(--accent2)',
                padding: '5px 14px', borderRadius: 20,
                fontFamily: 'var(--font-sans)', fontSize: 11,
                fontWeight: 500, cursor: 'pointer',
                letterSpacing: '.04em',
              }}
            >
              {cat}
            </button>
          ))}
        </div>

        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(3,1fr)', gap: 16 }}>
          {filtered.map((project, i) => (
            <ProjectCard key={project.id} project={project} index={i} />
          ))}
        </div>
      </div>
      <Footer />
    </div>
  )
}
