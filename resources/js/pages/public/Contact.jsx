import { useState } from 'react'
import { useSaved } from '../../context/SavedContext'
import Footer from '../../components/common/Footer'
import axios from 'axios'

const contactInfo = [
  { icon: '✉', label: 'Email Us',    value: 'hello@noveinteriors.com' },
  { icon: '◎', label: 'Follow Us',   value: '@noveinteriors' },
  { icon: '⊙', label: 'Studio',      value: 'New York, NY · By Appointment Only' },
]

export default function Contact() {
  const { saved } = useSaved()
  const [form, setForm]       = useState({ name: '', email: '', message: '' })
  const [submitted, setSubmitted] = useState(false)
  const [loading, setLoading]   = useState(false)

  const handleChange = (e) => setForm(prev => ({ ...prev, [e.target.name]: e.target.value }))

  const handleSubmit = async () => {
    if (!form.name || !form.email || !form.message) return
    setLoading(true)
    try {
      await axios.post('/api/contact', {
        ...form,
        savedProjects: saved.map(p => p.title),
      })
      setSubmitted(true)
    } catch (err) {
      // For now show success anyway (no backend yet)
      setSubmitted(true)
    } finally {
      setLoading(false)
    }
  }

  const inputStyle = {
    width: '100%', padding: '11px 14px',
    border: '1px solid var(--border)', borderRadius: 4,
    background: 'var(--base-white)',
    fontFamily: 'var(--font-sans)', fontSize: 13, color: 'var(--dark)',
    outline: 'none',
  }

  return (
    <div>
      <div style={{ padding: '52px 32px' }}>
        <div style={{ display: 'grid', gridTemplateColumns: '1fr 1.4fr', gap: 48, alignItems: 'start' }}>

          {/* Left — info */}
          <div>
            <h1 style={{ fontFamily: 'var(--font-serif)', fontSize: 42, fontWeight: 300, color: 'var(--dark)', marginBottom: 10 }}>
              Let's Connect
            </h1>
            <p style={{ fontSize: 13, color: 'var(--text-muted)', marginBottom: 32, lineHeight: 1.8 }}>
              Ready to transform your space? Reach out for inquiries, consultations, or simply to say hello.
            </p>

            {contactInfo.map((item, i) => (
              <div key={i} style={{ display: 'flex', alignItems: 'flex-start', gap: 14, marginBottom: 22 }}>
                <div style={{ width: 40, height: 40, background: 'var(--base-deep)', borderRadius: '50%', display: 'flex', alignItems: 'center', justifyContent: 'center', fontSize: 15, flexShrink: 0 }}>
                  {item.icon}
                </div>
                <div>
                  <div style={{ fontWeight: 500, fontSize: 13, color: 'var(--dark)', marginBottom: 2 }}>{item.label}</div>
                  <div style={{ fontSize: 12, color: 'var(--text-muted)' }}>{item.value}</div>
                </div>
              </div>
            ))}
          </div>

          {/* Right — form */}
          <div>
            {/* Saved projects banner */}
            {saved.length > 0 && (
              <div style={{
                background: 'var(--base-deep)', border: '1px solid var(--accent1)',
                borderRadius: 8, padding: '14px 16px', marginBottom: 18,
              }}>
                <div style={{ fontSize: 10, letterSpacing: '.1em', textTransform: 'uppercase', color: 'var(--accent2)', marginBottom: 8, fontWeight: 500 }}>
                  Your saved projects — included with this inquiry
                </div>
                <div>
                  {saved.map(p => (
                    <span key={p.id} style={{
                      display: 'inline-block', background: 'var(--accent1)', color: 'white',
                      borderRadius: 12, padding: '2px 10px', fontSize: 11, margin: 2,
                    }}>
                      {p.title}
                    </span>
                  ))}
                </div>
              </div>
            )}

            {/* Form fields */}
            {!submitted ? (
              <>
                <div style={{ marginBottom: 16 }}>
                  <label style={{ display: 'block', fontSize: 10, letterSpacing: '.12em', textTransform: 'uppercase', color: 'var(--text-muted)', marginBottom: 6, fontWeight: 500 }}>Name</label>
                  <input name="name" value={form.name} onChange={handleChange} placeholder="Your full name" style={inputStyle} />
                </div>
                <div style={{ marginBottom: 16 }}>
                  <label style={{ display: 'block', fontSize: 10, letterSpacing: '.12em', textTransform: 'uppercase', color: 'var(--text-muted)', marginBottom: 6, fontWeight: 500 }}>Email</label>
                  <input name="email" type="email" value={form.email} onChange={handleChange} placeholder="your@email.com" style={inputStyle} />
                </div>
                <div style={{ marginBottom: 16 }}>
                  <label style={{ display: 'block', fontSize: 10, letterSpacing: '.12em', textTransform: 'uppercase', color: 'var(--text-muted)', marginBottom: 6, fontWeight: 500 }}>Message</label>
                  <textarea name="message" value={form.message} onChange={handleChange} placeholder="Tell us about your project..." style={{ ...inputStyle, height: 100, resize: 'vertical' }} />
                </div>

                <button
                  onClick={handleSubmit}
                  disabled={loading}
                  style={{
                    width: '100%', background: 'var(--dark)', color: 'var(--base)',
                    border: 'none', borderRadius: 4, padding: 14,
                    fontFamily: 'var(--font-sans)', fontSize: 11,
                    letterSpacing: '.14em', textTransform: 'uppercase',
                    fontWeight: 500, cursor: loading ? 'not-allowed' : 'pointer',
                    opacity: loading ? .7 : 1,
                  }}
                >
                  {loading ? 'Sending...' : 'Send Message →'}
                </button>
                <p style={{ fontSize: 11, color: 'var(--text-muted)', textAlign: 'center', marginTop: 8 }}>
                  We'll respond within 24–48 hours
                </p>
              </>
            ) : (
              <div style={{
                background: 'var(--base-deep)', border: '1px solid var(--accent1)',
                borderRadius: 8, padding: 24, textAlign: 'center',
              }}>
                <div style={{ fontSize: 24, marginBottom: 12 }}>✓</div>
                <div style={{ fontFamily: 'var(--font-serif)', fontSize: 20, fontWeight: 300, color: 'var(--dark)', marginBottom: 8 }}>
                  Thank you, {form.name}!
                </div>
                <p style={{ fontSize: 13, color: 'var(--text-muted)', lineHeight: 1.7 }}>
                  We've received your message and will be in touch within 24–48 hours.<br />
                  A confirmation email is on its way to you.
                </p>
              </div>
            )}
          </div>
        </div>
      </div>
      <Footer />
    </div>
  )
}
