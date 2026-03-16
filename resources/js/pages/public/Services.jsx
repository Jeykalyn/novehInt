import Footer from '../../components/common/Footer'
import ServiceTierCard from '../../components/ui/ServiceTierCard'
import CallToAction from '../../components/sections/CallToAction'
import { SERVICES } from '../../utils/data'

export default function Services() {
  return (
    <div>
      <div style={{ padding: '52px 32px' }}>
        <div style={{ fontSize: 10, letterSpacing: '.18em', textTransform: 'uppercase', color: 'var(--accent1)', marginBottom: 8, fontWeight: 500 }}>What We Offer</div>
        <h1 style={{ fontFamily: 'var(--font-serif)', fontSize: 34, fontWeight: 300, color: 'var(--dark)', marginBottom: 8 }}>Design Services</h1>
        <p style={{ fontSize: 13, color: 'var(--text-muted)', maxWidth: 480, marginBottom: 32, lineHeight: 1.8 }}>
          Each tier is crafted to meet you where you are — from early ideas to full home transformation.
        </p>

        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(3,1fr)', gap: 20 }}>
          {SERVICES.map((tier, i) => (
            <ServiceTierCard key={i} tier={tier} featured={tier.featured} />
          ))}
        </div>
      </div>
      <CallToAction />
      <Footer />
    </div>
  )
}
