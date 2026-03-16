import { useNavigate } from 'react-router-dom'
import Hero from '../../components/sections/Hero'
import CallToAction from '../../components/sections/CallToAction'
import Footer from '../../components/common/Footer'
import ProjectCard from '../../components/ui/ProjectCard'
import { PROJECTS } from '../../utils/data'

export default function Landing() {
  const navigate = useNavigate()
  const featured = PROJECTS.slice(0, 3)

  return (
    <div>
      <Hero />

      {/* Featured Projects */}
      <div style={{ padding: '52px 32px' }}>
        <div style={{ fontSize: 10, letterSpacing: '.18em', textTransform: 'uppercase', color: 'var(--accent1)', marginBottom: 8, fontWeight: 500 }}>Selected Work</div>
        <h2 style={{ fontFamily: 'var(--font-serif)', fontSize: 34, fontWeight: 300, color: 'var(--dark)', marginBottom: 8 }}>Recent Projects</h2>
        <p style={{ fontSize: 13, color: 'var(--text-muted)', maxWidth: 480, marginBottom: 32, lineHeight: 1.8 }}>
          Each space is approached as an opportunity to bring clarity, purpose, and quiet luxury into everyday life.
        </p>

        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(3,1fr)', gap: 16 }}>
          {featured.map((project, i) => (
            <ProjectCard key={project.id} project={project} index={i} />
          ))}
        </div>

        <div style={{ textAlign: 'center', marginTop: 28 }}>
          <button
            onClick={() => navigate('/portfolio')}
            style={{
              background: 'none', border: '1.5px solid var(--dark)', color: 'var(--dark)',
              padding: '13px 38px', borderRadius: 28,
              fontFamily: 'var(--font-sans)', fontSize: 11,
              letterSpacing: '.14em', textTransform: 'uppercase',
              cursor: 'pointer', fontWeight: 500,
            }}
            onMouseEnter={e => { e.currentTarget.style.background = 'var(--dark)'; e.currentTarget.style.color = 'var(--base)' }}
            onMouseLeave={e => { e.currentTarget.style.background = 'none'; e.currentTarget.style.color = 'var(--dark)' }}
          >
            View All Projects →
          </button>
        </div>
      </div>

      <CallToAction />
      <Footer />
    </div>
  )
}
