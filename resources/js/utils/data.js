export const PROJECTS = [
  { id: 1,  title: 'Brooklyn Loft',     label: 'Loft Residence',  location: 'New York',      category: 'Residential',  year: 2024 },
  { id: 2,  title: 'Montclair Suite',   label: 'Master Suite',    location: 'New Jersey',    category: 'Bedroom',      year: 2024 },
  { id: 3,  title: 'Garden Café',       label: 'Café Interior',   location: 'Pennsylvania',  category: 'Commercial',   year: 2024 },
  { id: 4,  title: 'Open Living Space', label: 'Living Room',     location: 'Maryland',      category: 'Residential',  year: 2023 },
  { id: 5,  title: 'Minimal Kitchen',   label: 'Kitchen',         location: 'New Jersey',    category: 'Kitchen',      year: 2023 },
  { id: 6,  title: 'Airbnb Suite',      label: 'Hospitality',     location: 'Pennsylvania',  category: 'Hospitality',  year: 2023 },
]

export const SERVICES = [
  {
    eyebrow: 'Tier 1',
    name: 'Concept Design',
    tagline: 'Best for single room planning or early renovation ideas',
    includes: [
      'Design consultation (virtual or in-person)',
      'Space planning + layout strategy',
      'Material and finish direction',
      'Mood board + concept visuals',
      'Design summary document',
    ],
    featured: false,
  },
  {
    eyebrow: 'Tier 2',
    name: 'Design Development',
    tagline: 'Holistic planning for multiple rooms or partial renovations',
    includes: [
      'Everything in Concept Design',
      'Detailed space planning',
      'Lighting plan suggestions',
      'Virtual staging for visualization',
      'Basic architectural drawings',
    ],
    featured: true,
  },
  {
    eyebrow: 'Tier 3',
    name: 'Design + Build Vision',
    tagline: 'Full planning for renovations or whole-home transformations',
    includes: [
      'Full design concept development',
      'Architectural space planning',
      'Custom built-ins / millwork guidance',
      'Contractor-ready drawings',
      'Virtual renderings',
    ],
    featured: false,
  },
]
