import Footer from '../../components/common/Footer'
import CallToAction from '../../components/sections/CallToAction'

const philosophy = [
  { name: 'Intentional simplicity',    desc: 'Clean lines and purposeful layouts that allow a space to breathe' },
  { name: 'Architectural awareness',   desc: 'Working with the structure of a home to enhance how it functions' },
  { name: 'Material harmony',          desc: 'Combining finishes and textures that feel timeless and balanced' },
  { name: 'Human-centered design',     desc: 'Creating spaces around how people truly live' },
]

export default function About() {
  return (
    <div>
      <div style={{ padding: '52px 32px' }}>
        <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 48, alignItems: 'start' }}>

          {/* Text */}
          <div>
            <div style={{ fontSize: 10, letterSpacing: '.18em', textTransform: 'uppercase', color: 'var(--accent1)', marginBottom: 10, fontWeight: 500 }}>About the Studio</div>
            <h1 style={{ fontFamily: 'var(--font-serif)', fontSize: 38, fontWeight: 300, lineHeight: 1.2, color: 'var(--dark)', marginBottom: 20 }}>
              Design as a process<br />of <em style={{ fontStyle: 'italic', color: 'var(--accent2)' }}>renewal</em>
            </h1>
            <p style={{ fontSize: 13, color: 'var(--accent2)', lineHeight: 1.85, marginBottom: 14 }}>
              At Nové Interiors, we believe that thoughtfully designed spaces have the power to transform the way we live. Through intentional interiors and architectural awareness, the studio creates environments that feel refined, balanced, and deeply personal.
            </p>
            <p style={{ fontSize: 13, color: 'var(--accent2)', lineHeight: 1.85, marginBottom: 14 }}>
              Founded by <strong style={{ color: 'var(--dark)' }}>Annette Deutsch</strong>, Nové Interiors was built from a belief that design should not only be seen — but felt. Each project is approached as an opportunity to bring clarity, purpose, and quiet luxury into the spaces people inhabit every day.
            </p>
            <p style={{ fontSize: 13, color: 'var(--accent2)', lineHeight: 1.85, marginBottom: 24 }}>
              The name <em>Nové</em>, meaning "new," reflects the philosophy at the heart of the studio: design as a process of renewal.
            </p>

            {/* Philosophy */}
            <div>
              {philosophy.map((item, i) => (
                <div key={i} style={{ padding: '12px 0', borderBottom: '1px solid var(--border)', display: 'flex', gap: 14, alignItems: 'flex-start' }}>
                  <div style={{ width: 7, height: 7, background: 'var(--accent1)', borderRadius: '50%', marginTop: 6, flexShrink: 0 }} />
                  <div>
                    <div style={{ fontWeight: 500, color: 'var(--dark)', fontSize: 13, marginBottom: 2 }}>{item.name}</div>
                    <div style={{ fontSize: 12, color: 'var(--text-muted)' }}>{item.desc}</div>
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* Image placeholder */}
          <div>
            <div style={{
              background: 'linear-gradient(150deg,var(--base-deeper),var(--base-deep))',
              borderRadius: 12, height: 400,
              display: 'flex', alignItems: 'center', justifyContent: 'center',
              fontFamily: 'var(--font-serif)', fontStyle: 'italic',
              fontSize: 20, color: 'var(--accent2)', opacity: .7,
              position: 'relative', overflow: 'hidden',
            }}>
              <div style={{
                position: 'absolute', inset: 0, opacity: .07,
                backgroundImage: 'repeating-linear-gradient(45deg,var(--accent3) 0,var(--accent3) 1px,transparent 0,transparent 50%)',
                backgroundSize: '20px 20px',
              }} />
              <span style={{ position: 'relative' }}>Annette Deutsch</span>
            </div>

            {/* What We Do */}
            <div style={{ marginTop: 32, padding: 24, background: 'var(--base-white)', border: '1px solid var(--border)', borderRadius: 12 }}>
              <h3 style={{ fontFamily: 'var(--font-serif)', fontSize: 22, fontWeight: 300, color: 'var(--dark)', marginBottom: 12 }}>What We Do</h3>
              <p style={{ fontSize: 13, color: 'var(--accent2)', lineHeight: 1.8, marginBottom: 12 }}>
                At Nové Interiors, our work focuses on helping clients see the full potential of their spaces before transformation begins.
              </p>
              <p style={{ fontSize: 13, color: 'var(--accent2)', lineHeight: 1.8 }}>
                Rather than simply decorating a space, our goal is to create interiors that feel considered from the inside out — where form, function, and atmosphere exist in quiet balance.
              </p>
            </div>
          </div>
        </div>

        {/* Closing quote */}
        <div style={{
          fontFamily: 'var(--font-serif)', fontSize: 21, fontStyle: 'italic',
          fontWeight: 300, color: 'var(--accent2)', textAlign: 'center',
          padding: '36px 48px',
          borderTop: '1px solid var(--border)', borderBottom: '1px solid var(--border)',
          marginTop: 36, lineHeight: 1.65,
        }}>
          "This is more than design. It's the art of reclaiming space — within and around us."
        </div>
      </div>

      <CallToAction />
      <Footer />
    </div>
  )
}
