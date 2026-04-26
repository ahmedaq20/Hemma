import { useState, useEffect, useRef } from 'react'
import { MapContainer, TileLayer, Polygon, Tooltip } from 'react-leaflet'
import 'leaflet/dist/leaflet.css'
import './index.css'

// ─── Types ────────────────────────────────────────────────────────────────────
type Lang = 'ar' | 'en'

// ─── Area map data shape (injected from Laravel via window.__MASSAR_AREAS__) ──
interface AreaMapData {
  id: number
  name: string
  boundary_coordinates: [number, number][] | null  // each item: [lat, lng]
  center_lat: number | null
  center_lng: number | null
  zones_count: number
  people_count: number
}

declare global {
  interface Window {
    __MASSAR_STATS__?: {
      families?: number
      beneficiaries?: number
      projects?: number
      deliveries?: number
      active_areas?: number
    }
    __MASSAR_AREAS__?: AreaMapData[]
    __MASSAR_HOMEPAGE__?: Record<string, { is_visible: boolean; content: Record<string, any> }>
  }
}

// Helper: format a number nicely (e.g. 12453 → "+12,453")
function fmtStat(n: number | undefined, fallback: string): string {
  if (n == null || n === 0) return fallback
  return '+' + n.toLocaleString('en-US')
}

// ─── Translation dictionary ───────────────────────────────────────────────────
const t = {
  ar: {
    dir: 'rtl' as const,
    logo: 'مسار',
    logoSub: 'لإدارة الإغاثة الإنسانية',
    nav: {
      about: 'عن مسار',
      programs: 'البرامج',
      coverage: 'التغطية الجغرافية',
      news: 'الأخبار',
      contact: 'تواصل معنا',
    },
    hero: {
      badge: 'منظومة إغاثة متكاملة في قطاع غزة',
      title1: 'معاً نبني',
      title2: 'مستقبل أفضل',
      subtitle: 'نعمل على دعم الأسر النازحة وتوزيع المساعدات الإنسانية في قطاع غزة — بشفافية، وكفاءة، وإنسانية.',
      btn1: 'استكشف برامجنا',
      btn2: 'تعرف علينا',
      scroll: 'تمرير للأسفل',
    },
    stats: (s: Window['__MASSAR_STATS__']) => [
      { value: fmtStat(s?.families, '+12,000'), label: 'أسرة مستفيدة', icon: '👨‍👩‍👧‍👦' },
      { value: fmtStat(s?.projects, '47'), label: 'مشروع نشط', icon: '📋' },
      { value: String(s?.active_areas ?? 5), label: 'محافظات مغطاة', icon: '🗺️' },
      { value: fmtStat(s?.beneficiaries, '+12,000'), label: 'مستفيد مسجّل', icon: '🔄' },
    ],
    about: {
      tag: 'من نحن',
      title: 'رسالتنا في خدمة الإنسان',
      body: 'مسار منظومة متكاملة لإدارة الإغاثة الإنسانية في قطاع غزة، تعمل على ربط الأسر المتضررة بالمساعدات بطريقة منظمة وشفافة، مستعينةً بتقنيات حديثة لضمان الوصول العادل للجميع.',
      values: [
        { title: 'الشفافية', desc: 'رصد دقيق لكل مساعدة من المصدر حتى المستفيد' },
        { title: 'العدالة', desc: 'توزيع يراعي الأولويات الإنسانية والاحتياجات الفعلية' },
        { title: 'الكفاءة', desc: 'أنظمة رقمية تقلل الهدر وتسرّع وصول الدعم' },
      ],
      metrics: [
        { n: '98%', l: 'دقة البيانات' },
        { n: '24h', l: 'وقت الاستجابة' },
        { n: '100%', l: 'تغطية رقمية' },
      ],
      missionTitle: 'رسالتنا',
      missionBody: 'ضمان وصول المساعدات الإنسانية لكل أسرة محتاجة في قطاع غزة بشكل عادل وشفاف وفعّال.',
      badge: '✓ منظومة معتمدة رقمياً',
    },
    programs: {
      tag: 'برامجنا',
      title: 'خدمات شاملة للأسر المتضررة',
      subtitle: 'نقدم باقة متكاملة من الخدمات الإنسانية الموجهة لأسر قطاع غزة',
      more: 'اعرف المزيد',
      items: [
        { icon: '🏠', title: 'دعم الأسر', desc: 'تسجيل وتصنيف الأسر النازحة وتأمين احتياجاتها الأساسية بشكل منهجي.', color: '#1B6B4A' },
        { icon: '🏥', title: 'المساعدات الصحية', desc: 'توفير الاحتياجات الطبية والأدوية الضرورية للحالات الأكثر حاجة.', color: '#2E6E9E' },
        { icon: '🏗️', title: 'تقييم المساكن', desc: 'رصد وتوثيق الأضرار الإنشائية لدعم برامج إعادة التأهيل السكني.', color: '#7A4B1A' },
        { icon: '📦', title: 'توزيع المساعدات', desc: 'إدارة دورات توزيع المساعدات العينية والغذائية بعدالة وشفافية.', color: '#1B6B4A' },
      ],
    },
    map: {
      tag: 'التغطية الجغرافية',
      title: 'حضورنا في قطاع غزة',
      subtitle: 'نغطي جميع محافظات القطاع — من الشمال حتى رفح',
      govs: { north: 'شمال غزة', gaza: 'محافظة غزة', middle: 'الوسطى', khan: 'خان يونس', rafah: 'رفح' },
      info: 'انقر على أي محافظة لعرض تفاصيلها',
      families: 'أسرة',
      projects: 'مشاريع',
    },
    govData: {
      north: { families: '2,840', projects: 9 },
      gaza: { families: '4,120', projects: 14 },
      middle: { families: '1,960', projects: 8 },
      khan: { families: '2,380', projects: 11 },
      rafah: { families: '700', projects: 5 },
    },
    news: {
      tag: 'آخر الأخبار',
      title: 'تابع مستجداتنا',
      more: 'قراءة المزيد',
      items: [
        { date: '15 أبريل 2026', tag: 'إعلان', title: 'إطلاق الدورة الثالثة لتوزيع المساعدات الغذائية', desc: 'بدأت مسار بتنفيذ الدورة الثالثة لتوزيع المساعدات الغذائية التي تستهدف أكثر من 4,000 أسرة في مختلف محافظات القطاع.' },
        { date: '8 أبريل 2026', tag: 'تقرير', title: 'تقرير الإنجازات الربعي: 12,000 أسرة مستفيدة', desc: 'أصدرت مسار تقريرها الربعي الذي يرصد الإنجازات الميدانية ومؤشرات الأثر خلال الفترة الماضية.' },
        { date: '1 أبريل 2026', tag: 'شراكة', title: 'توسيع نطاق التغطية في منطقة الوسطى', desc: 'وقّعت مسار اتفاقيات شراكة جديدة لتوسيع نطاق خدماتها في منطقة دير البلح ومخيماتها.' },
      ],
    },
    contact: {
      title: 'هل أنت منظمة شريكة؟',
      body: 'نرحب بالتعاون مع المنظمات الإنسانية والحكومية لتوسيع نطاق خدماتنا وتحقيق أثر أكبر للمجتمع.',
    },
    footer: {
      desc: 'منظومة متكاملة لإدارة الإغاثة الإنسانية في قطاع غزة. نعمل بشفافية وكفاءة لخدمة الأسر المتضررة.',
      links: 'روابط سريعة',
      contact: 'تواصل معنا',
      email: 'info@massar.ps',
      phone: '+970 59 000 0000',
      address: 'قطاع غزة، فلسطين',
      rights: 'جميع الحقوق محفوظة © 2026 مسار',
      langLabel: 'اللغة:',
      langSwitch: 'English',
    },
  },
  en: {
    dir: 'ltr' as const,
    logo: 'Massar',
    logoSub: 'Humanitarian Relief Management',
    nav: {
      about: 'About Us',
      programs: 'Programs',
      coverage: 'Coverage',
      news: 'News',
      contact: 'Contact',
    },
    hero: {
      badge: 'Integrated Relief System — Gaza Strip',
      title1: 'Together We',
      title2: 'Build a Better Future',
      subtitle: 'Supporting displaced families and distributing humanitarian aid across Gaza Strip — with transparency, efficiency, and humanity.',
      btn1: 'Explore Programs',
      btn2: 'About Us',
      scroll: 'Scroll Down',
    },
    stats: (s: Window['__MASSAR_STATS__']) => [
      { value: fmtStat(s?.families, '12,000+'), label: 'Families Assisted', icon: '👨‍👩‍👧‍👦' },
      { value: fmtStat(s?.projects, '47'), label: 'Active Projects', icon: '📋' },
      { value: String(s?.active_areas ?? 5), label: 'Governorates', icon: '🗺️' },
      { value: fmtStat(s?.beneficiaries, '12,000+'), label: 'Registered Beneficiaries', icon: '🔄' },
    ],
    about: {
      tag: 'Who We Are',
      title: 'Our Mission to Serve Humanity',
      body: 'Massar is an integrated humanitarian relief management system for Gaza, connecting affected families with aid in an organized and transparent manner — leveraging modern technology to ensure fair access for all.',
      values: [
        { title: 'Transparency', desc: 'Precise tracking of every aid from source to beneficiary' },
        { title: 'Equity', desc: 'Distribution that prioritizes humanitarian needs fairly' },
        { title: 'Efficiency', desc: 'Digital systems that reduce waste and accelerate support' },
      ],
      metrics: [
        { n: '98%', l: 'Data Accuracy' },
        { n: '24h', l: 'Response Time' },
        { n: '100%', l: 'Digital Coverage' },
      ],
      missionTitle: 'Our Mission',
      missionBody: 'Ensuring humanitarian aid reaches every family in need across Gaza — fairly, transparently, and efficiently.',
      badge: '✓ Digitally Certified System',
    },
    programs: {
      tag: 'Our Programs',
      title: 'Comprehensive Services for Affected Families',
      subtitle: 'We provide an integrated suite of humanitarian services for families in Gaza',
      more: 'Learn more',
      items: [
        { icon: '🏠', title: 'Family Support', desc: 'Registration and classification of displaced families with systematic delivery of basic needs.', color: '#1B6B4A' },
        { icon: '🏥', title: 'Health Assistance', desc: 'Providing medical supplies and essential medications for the most vulnerable cases.', color: '#2E6E9E' },
        { icon: '🏗️', title: 'Housing Assessment', desc: 'Mapping and documenting structural damage to support housing rehabilitation programs.', color: '#7A4B1A' },
        { icon: '📦', title: 'Relief Distribution', desc: 'Managing in-kind and food aid distribution cycles with fairness and transparency.', color: '#1B6B4A' },
      ],
    },
    map: {
      tag: 'Geographic Coverage',
      title: 'Our Presence in Gaza',
      subtitle: 'We cover all governorates — from the north to Rafah',
      govs: { north: 'North Gaza', gaza: 'Gaza City', middle: 'Deir al-Balah', khan: 'Khan Yunis', rafah: 'Rafah' },
      info: 'Click on any governorate for details',
      families: 'Families',
      projects: 'Projects',
    },
    govData: {
      north: { families: '2,840', projects: 9 },
      gaza: { families: '4,120', projects: 14 },
      middle: { families: '1,960', projects: 8 },
      khan: { families: '2,380', projects: 11 },
      rafah: { families: '700', projects: 5 },
    },
    news: {
      tag: 'Latest News',
      title: 'Stay Updated',
      more: 'Read more',
      items: [
        { date: 'April 15, 2026', tag: 'Announcement', title: 'Launching the 3rd Food Aid Distribution Cycle', desc: 'Massar has begun the 3rd food aid distribution cycle targeting over 4,000 families across all governorates.' },
        { date: 'April 8, 2026', tag: 'Report', title: 'Quarterly Report: 12,000 Families Served', desc: 'Massar released its quarterly report tracking field achievements and impact indicators over the past period.' },
        { date: 'April 1, 2026', tag: 'Partnership', title: 'Expanding Coverage in Central Gaza', desc: 'Massar signed new partnership agreements to expand its services in Deir al-Balah and surrounding camps.' },
      ],
    },
    contact: {
      title: 'Are You a Partner Organization?',
      body: 'We welcome collaboration with humanitarian and government organizations to expand our reach and create greater community impact.',
    },
    footer: {
      desc: 'Integrated humanitarian relief management system for Gaza Strip. Operating with transparency and efficiency to serve affected families.',
      links: 'Quick Links',
      contact: 'Contact Us',
      email: 'info@massar.ps',
      phone: '+970 59 000 0000',
      address: 'Gaza Strip, Palestine',
      rights: 'All rights reserved © 2026 Massar',
      langLabel: 'Language:',
      langSwitch: 'العربية',
    },
  },
}

// ─── Colors palette for areas ────────────────────────────────────────────────
const AREA_COLORS = ['#2E8B57','#1B6B4A','#3AA876','#267A54','#48B884','#1E8449','#229954','#1D8348']

// ─── Leaflet Map Component ────────────────────────────────────────────────────
function LeafletAreaMap({ areas, onSelect, selected, lang }: {
  areas: AreaMapData[];
  onSelect: (id: string | null) => void;
  selected: string | null;
  lang: Lang;
}) {
  const validAreas = areas.filter(a => (a.boundary_coordinates?.length ?? 0) >= 3)
  const fontFamily = lang === 'ar' ? "'Cairo', sans-serif" : "'Inter', sans-serif"

  // Compute map center: average of all coordinates, or default Gaza center
  let center: [number, number] = [31.35, 34.35]
  if (validAreas.length > 0) {
    const allPts = validAreas.flatMap(a => a.boundary_coordinates!)
    const avgLat = allPts.reduce((s, p) => s + p[0], 0) / allPts.length
    const avgLng = allPts.reduce((s, p) => s + p[1], 0) / allPts.length
    center = [avgLat, avgLng]
  }

  return (
    <div style={{ borderRadius: 16, overflow: 'hidden', boxShadow: '0 16px 48px rgba(0,0,0,0.4)' }}>
      <MapContainer
        center={center}
        zoom={validAreas.length > 0 ? 12 : 11}
        style={{ height: 460, width: '100%' }}
        scrollWheelZoom={true}
        zoomControl={true}
      >
        {/* CartoDB Positron — clean light basemap */}
        <TileLayer
          url="https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png"
          attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/">CARTO</a>'
          subdomains="abcd"
          maxZoom={19}
        />

        {validAreas.map((area, i) => {
          const key = String(area.id)
          const isSelected = selected === key
          const baseColor = AREA_COLORS[i % AREA_COLORS.length]
          return (
            <Polygon
              key={area.id}
              positions={area.boundary_coordinates as [number, number][]}
              pathOptions={{
                color: isSelected ? '#D4A853' : 'white',
                weight: isSelected ? 3 : 2,
                fillColor: isSelected ? '#D4A853' : baseColor,
                fillOpacity: isSelected ? 0.72 : 0.55,
                opacity: 1,
              }}
              eventHandlers={{
                click: () => onSelect(isSelected ? null : key),
                mouseover: (e) => {
                  if (!isSelected) {
                    e.target.setStyle({ fillOpacity: 0.75, weight: 2.5, color: '#F0C97A' })
                  }
                },
                mouseout: (e) => {
                  if (!isSelected) {
                    e.target.setStyle({ fillOpacity: 0.55, weight: 2, color: 'white' })
                  }
                },
              }}
            >
              <Tooltip
                permanent
                direction="center"
                opacity={1}
                className="massar-area-label"
              >
                <span style={{ fontFamily, fontWeight: 700, fontSize: 12, color: '#1A1A1A' }}>
                  {area.name}
                </span>
              </Tooltip>
            </Polygon>
          )
        })}
      </MapContainer>
    </div>
  )
}

// ─── Static SVG fallback (when Leaflet has no areas to show) ─────────────────
function StaticGazaMap({ lang, onSelect, selected }: {
  lang: Lang;
  onSelect: (g: string | null) => void;
  selected: string | null;
}) {
  const tx = t[lang]
  const [hovered, setHovered] = useState<string | null>(null)
  const govColors: Record<string, string> = {
    north: '#2E8B57', gaza: '#1B6B4A', middle: '#3AA876', khan: '#267A54', rafah: '#48B884',
  }
  const getFill = (key: string) => selected === key ? '#D4A853' : hovered === key ? '#F0C97A' : govColors[key]
  const govs = [
    { key: 'north',  d: 'M 30 20 L 152 20 L 157 30 L 160 65 L 156 95 L 145 100 L 95 103 L 58 100 L 36 92 L 28 72 Z', labelX: 95, labelY: 62 },
    { key: 'gaza',   d: 'M 36 92 L 58 100 L 95 103 L 145 100 L 156 95 L 160 140 L 156 178 L 140 185 L 90 188 L 48 182 L 32 168 L 28 130 Z', labelX: 95, labelY: 142 },
    { key: 'middle', d: 'M 32 168 L 48 182 L 90 188 L 140 185 L 156 178 L 158 220 L 154 262 L 138 268 L 90 272 L 48 265 L 32 250 L 28 212 Z', labelX: 95, labelY: 225 },
    { key: 'khan',   d: 'M 32 250 L 48 265 L 90 272 L 138 268 L 154 262 L 156 308 L 150 348 L 136 356 L 88 358 L 44 350 L 30 336 L 28 290 Z', labelX: 93, labelY: 308 },
    { key: 'rafah',  d: 'M 30 336 L 44 350 L 88 358 L 136 356 L 150 348 L 152 392 L 148 432 L 140 448 L 92 452 L 50 446 L 36 430 L 28 388 Z', labelX: 92, labelY: 395 },
  ]
  const fontFamily = lang === 'ar' ? "'Cairo', sans-serif" : "'Inter', sans-serif"
  return (
    <div style={{ maxWidth: 260, margin: '0 auto', userSelect: 'none' }}>
      <svg viewBox="0 0 195 480" xmlns="http://www.w3.org/2000/svg"
        style={{ width: '100%', filter: 'drop-shadow(0 12px 40px rgba(0,0,0,0.35))' }}>
        <rect x="0" y="0" width="28" height="480" fill="#1a4a6e" opacity="0.4" rx="4"/>
        {govs.map(({ key, d, labelX, labelY }) => (
          <g key={key}>
            <path d={d} fill={getFill(key)} stroke="white" strokeWidth="2"
              style={{ cursor: 'pointer', transition: 'fill 0.22s ease' }}
              onClick={() => onSelect(selected === key ? null : key)}
              onMouseEnter={() => setHovered(key)}
              onMouseLeave={() => setHovered(null)}/>
            <text x={labelX} y={labelY} textAnchor="middle" fill="white" fontSize="10.5" fontWeight="700"
              style={{ pointerEvents: 'none', fontFamily }}>
              {tx.map.govs[key as keyof typeof tx.map.govs]}
            </text>
          </g>
        ))}
        <text x="14" y="260" textAnchor="middle" fill="rgba(100,180,255,0.55)" fontSize="8"
          transform="rotate(-90 14 260)" style={{ pointerEvents: 'none', fontFamily: "'Cairo', sans-serif" }}>
          البحر المتوسط
        </text>
        <g transform="translate(170, 458)">
          <circle r="13" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.25)" strokeWidth="1"/>
          <text textAnchor="middle" y="-3" fontSize="9" fill="white" fontWeight="700">N</text>
          <polygon points="0,-11 2,-5 -2,-5" fill="white"/>
        </g>
      </svg>
    </div>
  )
}

// ─── Scroll reveal hook ───────────────────────────────────────────────────────
function useReveal() {
  const ref = useRef<HTMLDivElement>(null)
  useEffect(() => {
    const el = ref.current
    if (!el) return
    const obs = new IntersectionObserver(
      ([entry]) => { if (entry.isIntersecting) el.classList.add('visible') },
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    )
    obs.observe(el)
    return () => obs.disconnect()
  }, [])
  return ref
}

// ─── Reveal section wrapper ───────────────────────────────────────────────────
function Reveal({ children, className, id }: { children: React.ReactNode; className?: string; id?: string }) {
  const ref = useReveal()
  return <div ref={ref} id={id} className={`reveal ${className ?? ''}`}>{children}</div>
}

// ─── Arrow icon ───────────────────────────────────────────────────────────────
function ArrowIcon({ rtl }: { rtl: boolean }) {
  return (
    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" className={rtl ? 'rotate-180' : ''}>
      <path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round"/>
    </svg>
  )
}

// ─── Main App ─────────────────────────────────────────────────────────────────
export default function App() {
  const [lang, setLang] = useState<Lang>('ar')
  const [scrolled, setScrolled] = useState(false)
  const [selectedGov, setSelectedGov] = useState<string | null>(null)
  const [menuOpen, setMenuOpen] = useState(false)

  const liveStats = typeof window !== 'undefined' ? window.__MASSAR_STATS__ : undefined
  const liveAreas: AreaMapData[] = (typeof window !== 'undefined' && Array.isArray(window.__MASSAR_AREAS__))
    ? window.__MASSAR_AREAS__!
    : []
  // "live" = DB areas exist AND at least one has real boundary coordinates
  const hasLiveAreas = liveAreas.length > 0

  const tx = t[lang]
  const isRTL = lang === 'ar'
  const stats = tx.stats(liveStats)

  // ── CMS helpers ────────────────────────────────────────────────────────────
  const cmsRaw = (typeof window !== 'undefined' && window.__MASSAR_HOMEPAGE__) ? window.__MASSAR_HOMEPAGE__ : {}
  const cmsSection = (key: string) => cmsRaw[key] ?? { is_visible: true, content: {} }
  const cmsVisible = (key: string) => cmsSection(key).is_visible !== false
  /** Return the CMS string for field_{lang} if non-empty, else null */
  const cmsText = (key: string, field: string): string | null => {
    const val = (cmsSection(key).content ?? {})[`${field}_${lang}`]
    return typeof val === 'string' && val.trim() ? val : null
  }
  /** Return CMS items array if non-empty, else null */
  const cmsItems = (key: string): any[] | null => {
    const items = (cmsSection(key).content ?? {}).items
    return Array.isArray(items) && items.length > 0 ? items : null
  }
  // Map tabler/icon-name → emoji for program icons from CMS
  const iconToEmoji: Record<string, string> = {
    home: '🏠', heart: '🏥', building: '🏗️', truck: '📦',
    users: '👨‍👩‍👧‍👦', school: '🏫', kitchen: '🍽️', shield: '🛡️',
    book: '📚', sun: '☀️', water: '💧', medical: '💊',
  }
  // Contact info: prefer CMS over footer defaults
  const cmsContactContent = cmsSection('contact').content ?? {}
  const contactEmail   = (cmsContactContent.email   as string) || tx.footer.email
  const contactPhone   = (cmsContactContent.phone   as string) || tx.footer.phone
  const contactAddress = (cmsContactContent[`address_${lang}`] as string) || tx.footer.address

  useEffect(() => {
    document.documentElement.dir = tx.dir
    document.body.style.fontFamily = lang === 'ar' ? "'Cairo', sans-serif" : "'Inter', sans-serif"
  }, [lang, tx.dir])

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 60)
    window.addEventListener('scroll', onScroll)
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  // Selected area info — live DB data or static fallback
  const selectedAreaInfo: AreaMapData | null = (hasLiveAreas && selectedGov)
    ? (liveAreas.find(a => String(a.id) === selectedGov) ?? null)
    : null
  const govInfo = (!hasLiveAreas && selectedGov)
    ? { name: tx.map.govs[selectedGov as keyof typeof tx.map.govs], ...tx.govData[selectedGov as keyof typeof tx.govData] }
    : null

  const newsTagColors = [
    { bg: '#e8f5ee', text: '#1B6B4A' },
    { bg: '#FEF3C7', text: '#92400E' },
    { bg: '#EFF6FF', text: '#1E40AF' },
  ]

  return (
    <div
      style={{
        fontFamily: lang === 'ar' ? "'Cairo', sans-serif" : "'Inter', sans-serif",
        direction: tx.dir,
        minHeight: '100vh',
        background: '#fff',
        overflowX: 'hidden',
      }}
    >
      {/* ══════════════════════════════════════════════
          NAVBAR
      ══════════════════════════════════════════════ */}
      <nav
        style={{
          position: 'fixed', top: 0, left: 0, right: 0, zIndex: 50,
          transition: 'all 0.3s ease',
          background: scrolled ? 'rgba(255,255,255,0.97)' : 'transparent',
          boxShadow: scrolled ? '0 2px 24px rgba(0,0,0,0.07)' : 'none',
          backdropFilter: scrolled ? 'blur(8px)' : 'none',
        }}
      >
        <div style={{ maxWidth: 1200, margin: '0 auto', padding: '0 24px' }}>
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', height: 70 }}>
            {/* Logo */}
            <div style={{ display: 'flex', alignItems: 'center', gap: 12 }}>
              <div style={{
                width: 42, height: 42, borderRadius: 12,
                background: 'linear-gradient(135deg, #1B6B4A, #2E8B57)',
                display: 'flex', alignItems: 'center', justifyContent: 'center',
                color: 'white', fontWeight: 800, fontSize: 18,
                boxShadow: '0 4px 14px rgba(27,107,74,0.4)',
                fontFamily: "'Cairo', sans-serif",
              }}>م</div>
              <div>
                <div style={{ fontWeight: 800, fontSize: 20, lineHeight: 1.2, color: scrolled ? '#1B6B4A' : 'white' }}>
                  {tx.logo}
                </div>
                <div style={{ fontSize: 11, color: scrolled ? '#888' : 'rgba(255,255,255,0.65)', lineHeight: 1 }}>
                  {tx.logoSub}
                </div>
              </div>
            </div>

            {/* Desktop nav links */}
            <div style={{ display: 'flex', alignItems: 'center', gap: 28 }} className="hidden lg:flex">
              {Object.entries(tx.nav).map(([key, label]) => (
                <a
                  key={key}
                  href={`#${key}`}
                  className="hover-underline"
                  style={{
                    fontSize: 14, fontWeight: 500,
                    color: scrolled ? '#444' : 'rgba(255,255,255,0.9)',
                    textDecoration: 'none', transition: 'color 0.2s',
                  }}
                >
                  {label}
                </a>
              ))}
            </div>

            {/* Right side */}
            <div style={{ display: 'flex', alignItems: 'center', gap: 12 }}>
              <button
                onClick={() => setLang(l => l === 'ar' ? 'en' : 'ar')}
                style={{
                  padding: '6px 18px', borderRadius: 99,
                  border: `2px solid ${scrolled ? '#1B6B4A' : 'rgba(255,255,255,0.65)'}`,
                  color: scrolled ? '#1B6B4A' : 'white',
                  background: 'transparent', cursor: 'pointer',
                  fontSize: 13, fontWeight: 700, transition: 'all 0.2s',
                  fontFamily: lang === 'ar' ? "'Inter', sans-serif" : "'Cairo', sans-serif",
                }}
                onMouseEnter={e => {
                  (e.target as HTMLButtonElement).style.background = scrolled ? '#1B6B4A' : 'rgba(255,255,255,0.15)'
                  if (scrolled) (e.target as HTMLButtonElement).style.color = 'white'
                }}
                onMouseLeave={e => {
                  (e.target as HTMLButtonElement).style.background = 'transparent'
                  if (scrolled) (e.target as HTMLButtonElement).style.color = '#1B6B4A'
                }}
              >
                {lang === 'ar' ? 'EN' : 'ع'}
              </button>

              {/* Mobile hamburger */}
              <button
                className="lg:hidden"
                onClick={() => setMenuOpen(!menuOpen)}
                style={{ background: 'none', border: 'none', cursor: 'pointer', color: scrolled ? '#333' : 'white', padding: 4 }}
              >
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
                  {menuOpen ? (
                    <>
                      <line x1="4" y1="4" x2="18" y2="18" stroke="currentColor" strokeWidth="2" strokeLinecap="round"/>
                      <line x1="18" y1="4" x2="4" y2="18" stroke="currentColor" strokeWidth="2" strokeLinecap="round"/>
                    </>
                  ) : (
                    <>
                      <line x1="3" y1="6" x2="19" y2="6" stroke="currentColor" strokeWidth="2" strokeLinecap="round"/>
                      <line x1="3" y1="11" x2="19" y2="11" stroke="currentColor" strokeWidth="2" strokeLinecap="round"/>
                      <line x1="3" y1="16" x2="19" y2="16" stroke="currentColor" strokeWidth="2" strokeLinecap="round"/>
                    </>
                  )}
                </svg>
              </button>
            </div>
          </div>
        </div>

        {/* Mobile menu */}
        {menuOpen && (
          <div style={{ background: 'white', borderTop: '1px solid #f0f0f0', padding: '8px 24px 16px' }}>
            {Object.entries(tx.nav).map(([key, label]) => (
              <a
                key={key}
                href={`#${key}`}
                onClick={() => setMenuOpen(false)}
                style={{ display: 'block', padding: '12px 0', color: '#444', fontWeight: 500, textDecoration: 'none', borderBottom: '1px solid #f8f8f8', fontSize: 15 }}
              >
                {label}
              </a>
            ))}
          </div>
        )}
      </nav>

      {/* ══════════════════════════════════════════════
          HERO
      ══════════════════════════════════════════════ */}
      <header
        id="about"
        style={{
          position: 'relative', minHeight: '100vh',
          display: 'flex', alignItems: 'center', justifyContent: 'center',
          background: 'linear-gradient(155deg, #072415 0%, #1B6B4A 38%, #1a4a32 65%, #0a2015 100%)',
          overflow: 'hidden',
        }}
      >
        {/* BG decorations */}
        <div style={{ position: 'absolute', inset: 0, pointerEvents: 'none', overflow: 'hidden' }}>
          <div style={{
            position: 'absolute', width: 700, height: 700, borderRadius: '50%',
            background: 'radial-gradient(circle, rgba(46,139,87,0.18), transparent)',
            top: -280, [isRTL ? 'right' : 'left']: -280,
          }} />
          <div style={{
            position: 'absolute', width: 500, height: 500, borderRadius: '50%',
            background: 'radial-gradient(circle, rgba(212,168,83,0.12), transparent)',
            bottom: -150, [isRTL ? 'left' : 'right']: -150,
          }} />
          <svg style={{ position: 'absolute', inset: 0, width: '100%', height: '100%', opacity: 0.04 }}>
            <defs>
              <pattern id="grid" width="55" height="55" patternUnits="userSpaceOnUse">
                <path d="M 55 0 L 0 0 0 55" fill="none" stroke="white" strokeWidth="0.5"/>
              </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)"/>
          </svg>
          {/* Floating orbs */}
          <div className="float-anim" style={{ position: 'absolute', width: 16, height: 16, borderRadius: '50%', background: '#D4A853', opacity: 0.35, top: '22%', [isRTL ? 'left' : 'right']: '18%' }} />
          <div className="float-anim" style={{ position: 'absolute', width: 10, height: 10, borderRadius: '50%', background: 'white', opacity: 0.2, top: '62%', [isRTL ? 'right' : 'left']: '22%', animationDelay: '1.8s' }} />
          <div className="float-anim" style={{ position: 'absolute', width: 8, height: 8, borderRadius: '50%', background: '#2E8B57', opacity: 0.4, top: '42%', [isRTL ? 'left' : 'right']: '8%', animationDelay: '0.9s' }} />
        </div>

        {/* Content */}
        <div style={{ position: 'relative', zIndex: 10, maxWidth: 880, margin: '0 auto', padding: '80px 24px 100px', textAlign: 'center' }}>
          {/* Badge */}
          <div
            className="fade-in-up"
            style={{
              display: 'inline-flex', alignItems: 'center', gap: 10,
              padding: '8px 22px', borderRadius: 99, marginBottom: 32,
              background: 'rgba(212,168,83,0.18)', border: '1px solid rgba(212,168,83,0.38)',
              color: '#F0C97A', fontSize: 13, fontWeight: 600,
            }}
          >
            <span className="pulse-ring" style={{ display: 'inline-block', width: 8, height: 8, borderRadius: '50%', background: '#D4A853' }} />
            {tx.hero.badge}
          </div>

          {/* Title */}
          <h1
            className="fade-in-up fade-in-up-delay-1"
            style={{ fontSize: 'clamp(42px, 8vw, 82px)', fontWeight: 900, lineHeight: 1.08, color: 'white', marginBottom: 24 }}
          >
            {cmsText('hero', 'title')
              ? <span className="gold-shimmer">{cmsText('hero', 'title')}</span>
              : <>{tx.hero.title1}{' '}<span className="gold-shimmer">{tx.hero.title2}</span></>
            }
          </h1>

          {/* Subtitle */}
          <p
            className="fade-in-up fade-in-up-delay-2"
            style={{ fontSize: 'clamp(16px, 2.2vw, 20px)', color: 'rgba(255,255,255,0.72)', maxWidth: 620, margin: '0 auto 40px', lineHeight: 1.75 }}
          >
            {cmsText('hero', 'subtitle') ?? tx.hero.subtitle}
          </p>

          {/* CTAs */}
          <div className="fade-in-up fade-in-up-delay-3" style={{ display: 'flex', flexWrap: 'wrap', gap: 16, justifyContent: 'center' }}>
            <a
              href="#programs"
              style={{
                padding: '14px 34px', borderRadius: 14, fontWeight: 700, fontSize: 15,
                background: 'linear-gradient(135deg, #D4A853, #F0C97A)',
                color: '#1A1A1A', textDecoration: 'none', display: 'inline-block',
                boxShadow: '0 6px 24px rgba(212,168,83,0.4)',
                transition: 'transform 0.2s, box-shadow 0.2s',
              }}
              onMouseEnter={e => { (e.currentTarget as HTMLAnchorElement).style.transform = 'scale(1.04)'; (e.currentTarget as HTMLAnchorElement).style.boxShadow = '0 10px 32px rgba(212,168,83,0.5)' }}
              onMouseLeave={e => { (e.currentTarget as HTMLAnchorElement).style.transform = 'scale(1)'; (e.currentTarget as HTMLAnchorElement).style.boxShadow = '0 6px 24px rgba(212,168,83,0.4)' }}
            >
              {cmsText('hero', 'cta_text') ?? tx.hero.btn1}
            </a>
            <a
              href="#about-section"
              style={{
                padding: '14px 34px', borderRadius: 14, fontWeight: 700, fontSize: 15,
                border: '2px solid rgba(255,255,255,0.38)', color: 'white',
                textDecoration: 'none', display: 'inline-block', transition: 'background 0.2s',
              }}
              onMouseEnter={e => (e.currentTarget as HTMLAnchorElement).style.background = 'rgba(255,255,255,0.1)'}
              onMouseLeave={e => (e.currentTarget as HTMLAnchorElement).style.background = 'transparent'}
            >
              {tx.hero.btn2}
            </a>
          </div>

          {/* Scroll indicator */}
          <div className="fade-in-up fade-in-up-delay-4" style={{ marginTop: 72, display: 'flex', flexDirection: 'column', alignItems: 'center', gap: 8, color: 'rgba(255,255,255,0.35)', fontSize: 12 }}>
            <span>{tx.hero.scroll}</span>
            <svg style={{ animation: 'bounce 1.5s ease-in-out infinite' }} width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path d="M9 3v12M4 11l5 5 5-5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round"/>
            </svg>
          </div>
        </div>

        {/* Bottom wave */}
        <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0 }}>
          <svg viewBox="0 0 1440 72" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style={{ width: '100%', height: 72, display: 'block' }}>
            <path d="M0,72 L0,36 Q180,0 360,36 Q540,72 720,36 Q900,0 1080,36 Q1260,72 1440,36 L1440,72 Z" fill="white"/>
          </svg>
        </div>
      </header>

      {/* ══════════════════════════════════════════════
          STATS
      ══════════════════════════════════════════════ */}
      {cmsVisible('stats') && <Reveal>
        <section style={{ padding: '60px 24px', background: 'white' }}>
          <div style={{ maxWidth: 1100, margin: '0 auto', display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(200px, 1fr))', gap: 20 }}>
            {stats.map((s, i) => (
              <div
                key={i}
                style={{
                  borderRadius: 20, padding: '28px 24px', textAlign: 'center', position: 'relative', overflow: 'hidden',
                  background: i % 2 === 0 ? 'linear-gradient(135deg, #1B6B4A, #2E8B57)' : '#F5F0E8',
                  color: i % 2 === 0 ? 'white' : '#1A1A1A',
                  boxShadow: i % 2 === 0 ? '0 8px 32px rgba(27,107,74,0.25)' : '0 4px 16px rgba(0,0,0,0.04)',
                }}
              >
                <div style={{ fontSize: 32, marginBottom: 8 }}>{s.icon}</div>
                <div style={{ fontSize: 38, fontWeight: 900, lineHeight: 1, marginBottom: 4, color: i % 2 === 0 ? 'white' : '#1B6B4A' }}>
                  {s.value}
                </div>
                <div style={{ fontSize: 13, fontWeight: 500, color: i % 2 === 0 ? 'rgba(255,255,255,0.78)' : '#666' }}>
                  {s.label}
                </div>
                {i % 2 === 0 && <div style={{ position: 'absolute', width: 80, height: 80, borderRadius: '50%', background: 'rgba(255,255,255,0.09)', bottom: -20, [isRTL ? 'left' : 'right']: -20 }} />}
              </div>
            ))}
          </div>
        </section>
      </Reveal>}

      {/* ══════════════════════════════════════════════
          ABOUT
      ══════════════════════════════════════════════ */}
      {cmsVisible('about') && <Reveal id="about-section">
        <section style={{ padding: '80px 24px', background: '#F5F0E8' }}>
          <div style={{ maxWidth: 1100, margin: '0 auto', display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(320px, 1fr))', gap: 60, alignItems: 'center' }}>
            {/* Text */}
            <div>
              <div style={{ display: 'flex', alignItems: 'center', gap: 12, marginBottom: 20 }}>
                <div className="gold-line" />
                <span style={{ fontSize: 12, fontWeight: 700, color: '#D4A853', textTransform: 'uppercase', letterSpacing: '0.12em' }}>
                  {tx.about.tag}
                </span>
              </div>
              <h2 style={{ fontSize: 'clamp(26px, 4vw, 38px)', fontWeight: 900, color: '#1A1A1A', marginBottom: 20, lineHeight: 1.2 }}>
                {cmsText('about', 'title') ?? tx.about.title}
              </h2>
              <p style={{ color: '#666', lineHeight: 1.85, fontSize: 16, marginBottom: 36 }}>
                {cmsText('about', 'body') ?? tx.about.body}
              </p>
              <div style={{ display: 'flex', flexDirection: 'column', gap: 18 }}>
                {tx.about.values.map((v, i) => (
                  <div key={i} style={{ display: 'flex', alignItems: 'flex-start', gap: 16 }}>
                    <div style={{
                      width: 38, height: 38, borderRadius: 10, flexShrink: 0, marginTop: 2,
                      background: 'linear-gradient(135deg, #1B6B4A, #2E8B57)',
                      display: 'flex', alignItems: 'center', justifyContent: 'center',
                    }}>
                      <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M2.5 7.5l2.5 2.5 6-6" stroke="white" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
                      </svg>
                    </div>
                    <div>
                      <div style={{ fontWeight: 700, fontSize: 15, color: '#1A1A1A' }}>{v.title}</div>
                      <div style={{ fontSize: 13, color: '#888', marginTop: 2 }}>{v.desc}</div>
                    </div>
                  </div>
                ))}
              </div>
            </div>

            {/* Visual card */}
            <div style={{ position: 'relative' }}>
              <div style={{
                borderRadius: 28, padding: '48px 40px', position: 'relative', overflow: 'hidden',
                background: 'linear-gradient(145deg, #1B6B4A 0%, #0d3d25 100%)',
                boxShadow: '0 24px 80px rgba(27,107,74,0.3)',
              }}>
                <div style={{ position: 'absolute', top: 0, [isRTL ? 'left' : 'right']: 0, width: 200, height: 200, borderRadius: '50%', background: 'radial-gradient(circle, rgba(212,168,83,0.15), transparent)', transform: 'translate(40%, -40%)' }} />
                <div style={{ position: 'relative', zIndex: 1, color: 'white' }}>
                  <div style={{ fontSize: 52, marginBottom: 12 }}>🕊️</div>
                  <div style={{ fontSize: 22, fontWeight: 900, marginBottom: 12 }}>{tx.about.missionTitle}</div>
                  <div style={{ color: 'rgba(255,255,255,0.7)', lineHeight: 1.7, fontSize: 14, marginBottom: 32 }}>
                    {tx.about.missionBody}
                  </div>
                  <div style={{ display: 'grid', gridTemplateColumns: 'repeat(3, 1fr)', gap: 12 }}>
                    {tx.about.metrics.map((m, i) => (
                      <div key={i} style={{ textAlign: 'center', background: 'rgba(255,255,255,0.08)', borderRadius: 12, padding: '16px 8px' }}>
                        <div style={{ fontSize: 22, fontWeight: 900, color: '#F0C97A' }}>{m.n}</div>
                        <div style={{ fontSize: 11, color: 'rgba(255,255,255,0.55)', marginTop: 4 }}>{m.l}</div>
                      </div>
                    ))}
                  </div>
                </div>
              </div>
              {/* Floating badge */}
              <div
                className="float-anim"
                style={{
                  position: 'absolute', bottom: -16,
                  [isRTL ? 'left' : 'right']: 24,
                  background: 'linear-gradient(135deg, #D4A853, #F0C97A)',
                  color: '#1A1A1A', fontWeight: 800, fontSize: 13,
                  padding: '12px 22px', borderRadius: 14,
                  boxShadow: '0 8px 32px rgba(212,168,83,0.35)',
                  whiteSpace: 'nowrap',
                }}
              >
                {tx.about.badge}
              </div>
            </div>
          </div>
        </section>
      </Reveal>}

      {/* ══════════════════════════════════════════════
          PROGRAMS
      ══════════════════════════════════════════════ */}
      {cmsVisible('programs') && <Reveal id="programs">
        <section style={{ padding: '80px 24px', background: 'white' }}>
          <div style={{ maxWidth: 1100, margin: '0 auto' }}>
            {/* Header */}
            <div style={{ textAlign: 'center', marginBottom: 56 }}>
              <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: 14, marginBottom: 16 }}>
                <div className="gold-line" />
                <span style={{ fontSize: 12, fontWeight: 700, color: '#D4A853', textTransform: 'uppercase', letterSpacing: '0.12em' }}>
                  {tx.programs.tag}
                </span>
                <div className="gold-line" />
              </div>
              <h2 style={{ fontSize: 'clamp(26px, 4vw, 38px)', fontWeight: 900, color: '#1A1A1A', marginBottom: 12 }}>
                {cmsText('programs', 'title') ?? tx.programs.title}
              </h2>
              <p style={{ color: '#888', maxWidth: 480, margin: '0 auto', lineHeight: 1.7, fontSize: 15 }}>
                {cmsText('programs', 'subtitle') ?? tx.programs.subtitle}
              </p>
            </div>

            {/* Cards */}
            <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(230px, 1fr))', gap: 24 }}>
              {(cmsItems('programs')
                ? cmsItems('programs')!.map((p: any) => ({
                    icon: iconToEmoji[p.icon] ?? '📋',
                    title: p[`title_${lang}`] || p.title_ar || '',
                    desc: p[`body_${lang}`] || p.body_ar || '',
                    color: '#1B6B4A',
                  }))
                : tx.programs.items
              ).map((p, i) => (
                <div
                  key={i}
                  className="program-card"
                  style={{ borderRadius: 20, padding: '28px 24px', background: 'white', boxShadow: '0 4px 20px rgba(0,0,0,0.06)' }}
                >
                  <div style={{
                    width: 56, height: 56, borderRadius: 16, fontSize: 26,
                    display: 'flex', alignItems: 'center', justifyContent: 'center',
                    background: `${p.color}14`, marginBottom: 18,
                  }}>
                    {p.icon}
                  </div>
                  <h3 style={{ fontWeight: 800, fontSize: 17, color: '#1A1A1A', marginBottom: 10 }}>{p.title}</h3>
                  <p style={{ color: '#777', fontSize: 13.5, lineHeight: 1.75 }}>{p.desc}</p>
                  <div style={{ display: 'flex', alignItems: 'center', gap: 6, marginTop: 20, color: '#1B6B4A', fontSize: 13, fontWeight: 700 }}>
                    <span>{tx.programs.more}</span>
                    <ArrowIcon rtl={isRTL} />
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>
      </Reveal>}

      {/* ══════════════════════════════════════════════
          MAP
      ══════════════════════════════════════════════ */}
      {cmsVisible('map') && <Reveal id="coverage">
        <section style={{
          padding: '80px 24px',
          background: 'linear-gradient(180deg, #0a2215 0%, #1B6B4A 100%)',
          position: 'relative', overflow: 'hidden',
        }}>
          {/* BG pattern */}
          <div style={{ position: 'absolute', inset: 0, opacity: 0.04, pointerEvents: 'none' }}>
            <svg width="100%" height="100%"><defs><pattern id="dots" width="28" height="28" patternUnits="userSpaceOnUse"><circle cx="14" cy="14" r="1.5" fill="white"/></pattern></defs><rect width="100%" height="100%" fill="url(#dots)"/></svg>
          </div>

          <div style={{ maxWidth: 1100, margin: '0 auto', position: 'relative', zIndex: 1 }}>
            {/* Header */}
            <div style={{ textAlign: 'center', marginBottom: 56 }}>
              <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: 14, marginBottom: 16 }}>
                <div style={{ width: 40, height: 1, background: 'rgba(212,168,83,0.5)' }} />
                <span style={{ fontSize: 12, fontWeight: 700, color: '#D4A853', textTransform: 'uppercase', letterSpacing: '0.12em' }}>
                  {tx.map.tag}
                </span>
                <div style={{ width: 40, height: 1, background: 'rgba(212,168,83,0.5)' }} />
              </div>
              <h2 style={{ fontSize: 'clamp(26px, 4vw, 38px)', fontWeight: 900, color: 'white', marginBottom: 12 }}>
                {cmsText('map', 'title') ?? tx.map.title}
              </h2>
              <p style={{ color: 'rgba(255,255,255,0.6)', maxWidth: 420, margin: '0 auto', fontSize: 15 }}>
                {cmsText('map', 'subtitle') ?? tx.map.subtitle}
              </p>
            </div>

            {/* Map + legend */}
            <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))', gap: 48, alignItems: 'center' }}>

              {/* ── MAP COLUMN ── */}
              <div style={{ order: isRTL ? 2 : 1 }}>
                {hasLiveAreas ? (
                  /* Leaflet map — real tiles + polygon boundaries from DB */
                  <LeafletAreaMap
                    areas={liveAreas}
                    onSelect={setSelectedGov}
                    selected={selectedGov}
                    lang={lang}
                  />
                ) : (
                  /* Static SVG fallback — used only when DB has no areas */
                  <StaticGazaMap
                    lang={lang}
                    onSelect={setSelectedGov}
                    selected={selectedGov}
                  />
                )}
                <p style={{ textAlign: 'center', color: 'rgba(255,255,255,0.35)', fontSize: 12, marginTop: 12 }}>
                  {tx.map.info}
                </p>
              </div>

              {/* ── LEGEND + DETAIL COLUMN ── */}
              <div style={{ order: isRTL ? 1 : 2 }}>

                {/* ─ LIVE areas list ─ */}
                {hasLiveAreas ? (
                  <div style={{ display: 'flex', flexDirection: 'column', gap: 10, marginBottom: 20 }}>
                    {liveAreas.map((area, i) => {
                      const key = String(area.id)
                      const isActive = selectedGov === key
                      return (
                        <button
                          key={area.id}
                          onClick={() => setSelectedGov(isActive ? null : key)}
                          style={{
                            width: '100%', padding: '13px 18px', borderRadius: 14, cursor: 'pointer',
                            background: isActive ? '#D4A853' : 'rgba(255,255,255,0.1)',
                            border: isActive ? '2px solid #D4A853' : '2px solid rgba(255,255,255,0.1)',
                            color: isActive ? '#1A1A1A' : 'white',
                            display: 'flex', alignItems: 'center', justifyContent: 'space-between',
                            transition: 'all 0.22s ease', fontFamily: 'inherit', fontSize: 14,
                          }}
                          onMouseEnter={e => { if (!isActive) (e.currentTarget as HTMLButtonElement).style.background = 'rgba(255,255,255,0.18)' }}
                          onMouseLeave={e => { if (!isActive) (e.currentTarget as HTMLButtonElement).style.background = 'rgba(255,255,255,0.1)' }}
                        >
                          <div style={{ display: 'flex', alignItems: 'center', gap: 10 }}>
                            <div style={{
                              width: 10, height: 10, borderRadius: '50%', flexShrink: 0,
                              background: isActive ? '#1A1A1A' : AREA_COLORS[i % AREA_COLORS.length],
                            }} />
                            <span style={{ fontWeight: 600 }}>{area.name}</span>
                          </div>
                          <div style={{ fontSize: 12, opacity: 0.7, display: 'flex', gap: 12 }}>
                            <span>{area.people_count.toLocaleString()} {lang === 'ar' ? 'شخص' : 'people'}</span>
                            <span>{area.zones_count} {lang === 'ar' ? 'أحياء' : 'zones'}</span>
                          </div>
                        </button>
                      )
                    })}
                  </div>
                ) : (
                  /* ─ Static fallback legend ─ */
                  <div style={{ display: 'flex', flexDirection: 'column', gap: 10, marginBottom: 20 }}>
                    {Object.entries(tx.map.govs).map(([key, name]) => {
                      const data = tx.govData[key as keyof typeof tx.govData]
                      const isActive = selectedGov === key
                      return (
                        <button
                          key={key}
                          onClick={() => setSelectedGov(isActive ? null : key)}
                          style={{
                            width: '100%', padding: '14px 18px', borderRadius: 14, cursor: 'pointer',
                            background: isActive ? '#D4A853' : 'rgba(255,255,255,0.1)',
                            border: isActive ? '2px solid #D4A853' : '2px solid rgba(255,255,255,0.1)',
                            color: isActive ? '#1A1A1A' : 'white',
                            display: 'flex', alignItems: 'center', justifyContent: 'space-between',
                            transition: 'all 0.22s ease', fontFamily: 'inherit', fontSize: 14,
                          }}
                          onMouseEnter={e => { if (!isActive) (e.currentTarget as HTMLButtonElement).style.background = 'rgba(255,255,255,0.18)' }}
                          onMouseLeave={e => { if (!isActive) (e.currentTarget as HTMLButtonElement).style.background = 'rgba(255,255,255,0.1)' }}
                        >
                          <div style={{ display: 'flex', alignItems: 'center', gap: 10 }}>
                            <div style={{ width: 10, height: 10, borderRadius: '50%', background: isActive ? '#1A1A1A' : '#2E8B57', flexShrink: 0 }} />
                            <span style={{ fontWeight: 600 }}>{name}</span>
                          </div>
                          <div style={{ fontSize: 12, opacity: 0.7, display: 'flex', gap: 12 }}>
                            <span>{data.families} {tx.map.families}</span>
                            <span>{data.projects} {tx.map.projects}</span>
                          </div>
                        </button>
                      )
                    })}
                  </div>
                )}

                {/* ─ Detail card: live area ─ */}
                {selectedAreaInfo && (
                  <div style={{
                    borderRadius: 16, padding: '20px 22px',
                    background: 'rgba(212,168,83,0.12)', border: '1px solid rgba(212,168,83,0.3)',
                  }}>
                    <div style={{ color: '#D4A853', fontWeight: 800, fontSize: 17, marginBottom: 16 }}>
                      {selectedAreaInfo.name}
                    </div>
                    <div style={{ display: 'grid', gridTemplateColumns: 'repeat(3, 1fr)', gap: 10 }}>
                      {[
                        { v: selectedAreaInfo.people_count.toLocaleString(), l: lang === 'ar' ? 'شخص' : 'People' },
                        { v: selectedAreaInfo.zones_count, l: lang === 'ar' ? 'أحياء' : 'Zones' },
                        {
                          v: selectedAreaInfo.boundary_coordinates?.length
                            ? `${selectedAreaInfo.boundary_coordinates.length} pt`
                            : '—',
                          l: lang === 'ar' ? 'حدود' : 'Boundary',
                        },
                      ].map((item, i) => (
                        <div key={i} style={{ background: 'rgba(255,255,255,0.1)', borderRadius: 12, padding: '14px 10px', textAlign: 'center' }}>
                          <div style={{ fontSize: 22, fontWeight: 900, color: 'white' }}>{item.v}</div>
                          <div style={{ fontSize: 11, color: 'rgba(255,255,255,0.55)', marginTop: 4 }}>{item.l}</div>
                        </div>
                      ))}
                    </div>
                  </div>
                )}

                {/* ─ Detail card: static fallback ─ */}
                {govInfo && (
                  <div style={{
                    borderRadius: 16, padding: '20px 22px',
                    background: 'rgba(212,168,83,0.12)', border: '1px solid rgba(212,168,83,0.3)',
                  }}>
                    <div style={{ color: '#D4A853', fontWeight: 800, fontSize: 17, marginBottom: 16 }}>{govInfo.name}</div>
                    <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 12 }}>
                      {[
                        { v: govInfo.families, l: tx.map.families },
                        { v: govInfo.projects, l: tx.map.projects },
                      ].map((item, i) => (
                        <div key={i} style={{ background: 'rgba(255,255,255,0.1)', borderRadius: 12, padding: '16px 12px', textAlign: 'center' }}>
                          <div style={{ fontSize: 26, fontWeight: 900, color: 'white' }}>{item.v}</div>
                          <div style={{ fontSize: 12, color: 'rgba(255,255,255,0.55)', marginTop: 4 }}>{item.l}</div>
                        </div>
                      ))}
                    </div>
                  </div>
                )}
              </div>
            </div>
          </div>
        </section>
      </Reveal>}

      {/* ══════════════════════════════════════════════
          NEWS
      ══════════════════════════════════════════════ */}
      {cmsVisible('news') && <Reveal id="news">
        <section style={{ padding: '80px 24px', background: 'white' }}>
          <div style={{ maxWidth: 1100, margin: '0 auto' }}>
            <div style={{ textAlign: 'center', marginBottom: 52 }}>
              <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: 14, marginBottom: 16 }}>
                <div className="gold-line" />
                <span style={{ fontSize: 12, fontWeight: 700, color: '#D4A853', textTransform: 'uppercase', letterSpacing: '0.12em' }}>
                  {tx.news.tag}
                </span>
                <div className="gold-line" />
              </div>
              <h2 style={{ fontSize: 'clamp(26px, 4vw, 38px)', fontWeight: 900, color: '#1A1A1A' }}>
                {cmsText('news', 'title') ?? tx.news.title}
              </h2>
            </div>

            <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))', gap: 24 }}>
              {(cmsItems('news')
                ? cmsItems('news')!.map((n: any) => ({
                    date: n[`date_${lang}`] || n.date_ar || '',
                    tag: '',
                    title: n[`title_${lang}`] || n.title_ar || '',
                    desc: n[`body_${lang}`] || n.body_ar || '',
                  }))
                : tx.news.items
              ).map((n, i) => (
                <article
                  key={i}
                  className="news-card"
                  style={{ borderRadius: 20, overflow: 'hidden', background: 'white', border: '1px solid #f0f0f0' }}
                >
                  {/* Color accent top */}
                  <div style={{
                    height: 5,
                    background: i === 0
                      ? 'linear-gradient(90deg, #1B6B4A, #2E8B57)'
                      : i === 1
                      ? 'linear-gradient(90deg, #D4A853, #F0C97A)'
                      : 'linear-gradient(90deg, #2E6E9E, #4A9CC4)',
                  }} />
                  <div style={{ padding: '24px 22px' }}>
                    <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: 16 }}>
                      {n.tag && <span style={{
                        fontSize: 11, fontWeight: 700, padding: '4px 12px', borderRadius: 99,
                        background: newsTagColors[i % newsTagColors.length].bg, color: newsTagColors[i % newsTagColors.length].text,
                      }}>
                        {n.tag}
                      </span>}
                      <span style={{ fontSize: 12, color: '#aaa', marginRight: n.tag ? 0 : 'auto' }}>{n.date}</span>
                    </div>
                    <h3 style={{ fontWeight: 800, fontSize: 16, color: '#1A1A1A', lineHeight: 1.45, marginBottom: 12 }}>
                      {n.title}
                    </h3>
                    <p style={{ color: '#777', fontSize: 13.5, lineHeight: 1.75 }}>{n.desc}</p>
                    <div style={{ display: 'flex', alignItems: 'center', gap: 6, marginTop: 18, color: '#1B6B4A', fontSize: 13, fontWeight: 700 }}>
                      <span>{tx.news.more}</span>
                      <ArrowIcon rtl={isRTL} />
                    </div>
                  </div>
                </article>
              ))}
            </div>
          </div>
        </section>
      </Reveal>}

      {/* ══════════════════════════════════════════════
          CONTACT BANNER
      ══════════════════════════════════════════════ */}
      {cmsVisible('contact') && <Reveal id="contact">
        <section style={{ padding: '60px 24px', background: '#F5F0E8' }}>
          <div style={{ maxWidth: 900, margin: '0 auto' }}>
            <div style={{
              borderRadius: 28, padding: '60px 48px', textAlign: 'center', position: 'relative', overflow: 'hidden',
              background: 'linear-gradient(140deg, #1B6B4A 0%, #0a2215 100%)',
              boxShadow: '0 24px 80px rgba(27,107,74,0.28)',
            }}>
              <div style={{ position: 'absolute', inset: 0, opacity: 0.05 }}>
                <svg width="100%" height="100%"><defs><pattern id="dotsb" width="22" height="22" patternUnits="userSpaceOnUse"><circle cx="11" cy="11" r="1.2" fill="white"/></pattern></defs><rect width="100%" height="100%" fill="url(#dotsb)"/></svg>
              </div>
              <div style={{ position: 'relative', zIndex: 1 }}>
                <div style={{ fontSize: 44, marginBottom: 12 }}>🤝</div>
                <h2 style={{ fontSize: 'clamp(22px, 3vw, 32px)', fontWeight: 900, color: 'white', marginBottom: 12 }}>
                  {cmsText('contact', 'title') ?? tx.contact.title}
                </h2>
                <p style={{ color: 'rgba(255,255,255,0.68)', maxWidth: 520, margin: '0 auto 32px', lineHeight: 1.75, fontSize: 15 }}>
                  {cmsText('contact', 'body') ?? tx.contact.body}
                </p>
                <a
                  href={`mailto:${contactEmail}`}
                  style={{
                    display: 'inline-flex', alignItems: 'center', gap: 10,
                    padding: '14px 32px', borderRadius: 14, fontWeight: 800, fontSize: 15,
                    background: 'linear-gradient(135deg, #D4A853, #F0C97A)', color: '#1A1A1A',
                    textDecoration: 'none', boxShadow: '0 6px 24px rgba(212,168,83,0.4)',
                    transition: 'transform 0.2s',
                  }}
                  onMouseEnter={e => (e.currentTarget as HTMLAnchorElement).style.transform = 'scale(1.04)'}
                  onMouseLeave={e => (e.currentTarget as HTMLAnchorElement).style.transform = 'scale(1)'}
                >
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                    <rect x="2" y="4" width="14" height="10" rx="1.5" stroke="currentColor" strokeWidth="1.5"/>
                    <path d="M2 6l7 5 7-5" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round"/>
                  </svg>
                  {contactEmail}
                </a>
              </div>
            </div>
          </div>
        </section>
      </Reveal>}

      {/* ══════════════════════════════════════════════
          FOOTER
      ══════════════════════════════════════════════ */}
      <footer style={{ background: '#081510', paddingTop: 64 }}>
        <div style={{ maxWidth: 1100, margin: '0 auto', padding: '0 24px 60px' }}>
          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(200px, 1fr))', gap: 40, paddingBottom: 48, borderBottom: '1px solid rgba(255,255,255,0.08)' }}>
            {/* Brand */}
            <div>
              <div style={{ display: 'flex', alignItems: 'center', gap: 12, marginBottom: 16 }}>
                <div style={{
                  width: 40, height: 40, borderRadius: 11,
                  background: 'linear-gradient(135deg, #1B6B4A, #2E8B57)',
                  display: 'flex', alignItems: 'center', justifyContent: 'center',
                  color: 'white', fontWeight: 800, fontSize: 16, fontFamily: "'Cairo', sans-serif",
                }}>م</div>
                <div>
                  <div style={{ fontWeight: 800, color: 'white', fontSize: 19 }}>{tx.logo}</div>
                  <div style={{ color: 'rgba(255,255,255,0.35)', fontSize: 11 }}>{tx.logoSub}</div>
                </div>
              </div>
              <p style={{ color: 'rgba(255,255,255,0.42)', fontSize: 13.5, lineHeight: 1.75 }}>
                {tx.footer.desc}
              </p>
            </div>

            {/* Links */}
            <div>
              <h4 style={{ color: 'white', fontWeight: 700, marginBottom: 20, fontSize: 15 }}>{tx.footer.links}</h4>
              <ul style={{ listStyle: 'none', display: 'flex', flexDirection: 'column', gap: 10 }}>
                {Object.entries(tx.nav).map(([key, label]) => (
                  <li key={key}>
                    <a
                      href={`#${key}`}
                      style={{ color: 'rgba(255,255,255,0.42)', fontSize: 14, textDecoration: 'none', transition: 'color 0.2s' }}
                      onMouseEnter={e => (e.currentTarget as HTMLAnchorElement).style.color = '#D4A853'}
                      onMouseLeave={e => (e.currentTarget as HTMLAnchorElement).style.color = 'rgba(255,255,255,0.42)'}
                    >
                      {label}
                    </a>
                  </li>
                ))}
              </ul>
            </div>

            {/* Contact */}
            <div>
              <h4 style={{ color: 'white', fontWeight: 700, marginBottom: 20, fontSize: 15 }}>{tx.footer.contact}</h4>
              <ul style={{ display: 'flex', flexDirection: 'column', gap: 12 }}>
                {[
                  { icon: '✉️', val: contactEmail },
                  { icon: '📞', val: contactPhone },
                  { icon: '📍', val: contactAddress },
                ].map((c, i) => (
                  <li key={i} style={{ display: 'flex', alignItems: 'center', gap: 10, color: 'rgba(255,255,255,0.42)', fontSize: 13.5 }}>
                    <span style={{ fontSize: 14 }}>{c.icon}</span>
                    <span>{c.val}</span>
                  </li>
                ))}
              </ul>
            </div>
          </div>

          {/* Bottom bar */}
          <div style={{ paddingTop: 28, display: 'flex', flexWrap: 'wrap', alignItems: 'center', justifyContent: 'space-between', gap: 12 }}>
            <p style={{ color: 'rgba(255,255,255,0.25)', fontSize: 13 }}>{tx.footer.rights}</p>
            <div style={{ display: 'flex', alignItems: 'center', gap: 8 }}>
              <span style={{ color: 'rgba(255,255,255,0.25)', fontSize: 13 }}>{tx.footer.langLabel}</span>
              <button
                onClick={() => setLang(l => l === 'ar' ? 'en' : 'ar')}
                style={{
                  background: 'none', border: 'none', cursor: 'pointer',
                  color: '#D4A853', fontWeight: 700, fontSize: 13,
                  fontFamily: lang === 'ar' ? "'Inter', sans-serif" : "'Cairo', sans-serif",
                  transition: 'color 0.2s',
                }}
                onMouseEnter={e => (e.currentTarget as HTMLButtonElement).style.color = '#F0C97A'}
                onMouseLeave={e => (e.currentTarget as HTMLButtonElement).style.color = '#D4A853'}
              >
                {tx.footer.langSwitch}
              </button>
            </div>
          </div>
        </div>
      </footer>

      {/* Bounce keyframes inline */}
      <style>{`
        @keyframes bounce {
          0%, 100% { transform: translateY(0); }
          50% { transform: translateY(8px); }
        }
      `}</style>
    </div>
  )
}
