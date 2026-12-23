import { createFileRoute, Link } from "@tanstack/react-router";
import {
  ArrowRight, Award, Briefcase, CheckCircle2, Globe, GraduationCap, Leaf, Lock, QrCode, ShieldCheck, Target, Zap,
} from "lucide-react";
import { ServiceCard, CourseCard } from "@/components/site/cards";
import { industryIcons } from "@/components/site/icons";
import { Container, Eyebrow, FeatureCard, Pill, SectionHeading, btn } from "@/components/site/ui";
import { ordered, services, SERVICE_ORDER } from "@/lib/content";
import { pageHead } from "@/lib/site";
import { usePublishedCourses } from "@/hooks/use-academy-courses";

export const Route = createFileRoute("/")({
  head: () => pageHead("Worldison Ecosystem", "Worldison is an integrated services company delivering HSE, environmental, cleaning, fumigation, security, training, and consultancy."),
  component: Index,
});

const heroCards = [
  { icon: ShieldCheck, title: "HSE & Safety", dark: true },
  { icon: Leaf, title: "Environmental" },
  { icon: Lock, title: "Security", dark: true },
  { icon: GraduationCap, title: "Academy" },
];
const stats = [["15+", "Years of Operation"], ["500+", "Projects Completed"], ["1,200+", "Professionals Trained"], ["50+", "Corporate Clients"]];
const homeIndustries = [["oil-and-gas", "Oil & Gas"], ["manufacturing", "Manufacturing"], ["construction", "Construction"], ["logistics", "Logistics"], ["aviation", "Aviation"], ["healthcare", "Healthcare"], ["hospitality", "Hospitality"], ["retail", "Retail"]] as const;
const why = [
  { icon: Award, title: "Certified Expertise", text: "Our team holds internationally recognised certifications across HSE, environmental management, and quality assurance." },
  { icon: Globe, title: "Nationwide Coverage", text: "Operating across Nigeria with the capacity to mobilise teams and equipment to any site within 48 hours." },
  { icon: Zap, title: "Rapid Response", text: "Emergency response capability with dedicated teams available 24/7 for critical HSE and environmental incidents." },
  { icon: Target, title: "Outcome-Driven", text: "Every engagement is measured against clear KPIs and deliverables, ensuring tangible value for every client." },
];
const academyPoints = ["Browse and register for courses online", "Secure online payment", "Download verifiable digital certificates", "QR-code certificate verification"];

function Index() {
  const { courses, error, loading } = usePublishedCourses();
  return (
    <>
      {/* Hero */}
      <section className="light-grid -mt-20 pt-20">
        <Container className="grid items-center gap-12 py-20 lg:grid-cols-2 lg:py-24">
          <div>
            <Pill icon={ShieldCheck}>Integrated HSE · Environmental · Security · Training</Pill>
            <h1 className="mt-6 text-5xl font-extrabold leading-[1.02] tracking-tight text-foreground sm:text-6xl">
              Building safer, cleaner, and more compliant work environments
            </h1>
            <p className="mt-6 max-w-xl text-lg leading-relaxed text-muted-foreground">
              Worldison is an integrated services company delivering HSE, environmental, cleaning, fumigation, security, training, and consultancy — backed by a digital ecosystem that keeps every project transparent and accountable.
            </p>
            <div className="mt-8 flex flex-wrap gap-3">
              <Link to="/request-service" search={{ service: undefined }} className={`${btn.green} px-8`}>Request a Service <ArrowRight className="size-4" /></Link>
              <Link to="/services" className={`${btn.outline} px-8`}>Explore Services</Link>
            </div>
            <div className="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted-foreground">
              {["ISO-Aligned", "24/7 Response", "Certified Team", "Digital Reporting"].map((t) => (
                <span key={t} className="flex items-center gap-1.5"><CheckCircle2 className="size-4 text-accent" />{t}</span>
              ))}
            </div>
          </div>
          <div className="relative grid grid-cols-2 gap-4">
            {heroCards.map((c, i) => (
              <div key={c.title} className={`rounded-xl border border-border bg-card p-6 shadow-sm ${i % 2 === 1 ? "translate-y-8" : ""}`}>
                <div className={`flex size-12 items-center justify-center rounded-lg ${c.dark ? "bg-primary text-primary-foreground" : "bg-accent text-accent-foreground"}`}><c.icon className="size-5" /></div>
                <h3 className="mt-8 font-semibold text-foreground">{c.title}</h3>
                <p className="mt-1 text-sm text-muted-foreground">Professional services</p>
              </div>
            ))}
            <div className="absolute top-[60%] -left-4 flex items-center gap-3 rounded-lg bg-primary px-4 py-3 text-primary-foreground shadow-lg">
              <div className="flex size-10 items-center justify-center rounded-md bg-accent"><Award className="size-5" /></div>
              <div><p className="text-xs opacity-70">Trusted by</p><p className="font-semibold">50+ Companies</p></div>
            </div>
          </div>
        </Container>
      </section>

      {/* Stats */}
      <section className="bg-brand-dark py-14 text-brand-dark-foreground">
        <Container className="grid grid-cols-2 gap-8 text-center md:grid-cols-4">
          {stats.map(([n, l]) => (
            <div key={l}><p className="font-heading text-4xl font-bold text-accent">{n}</p><p className="mt-1 text-brand-dark-foreground/80">{l}</p></div>
          ))}
        </Container>
      </section>

      {/* Services */}
      <section className="py-24">
        <Container>
          <SectionHeading eyebrow={<Eyebrow>What We Do</Eyebrow>} title="Integrated services for every operational need"
            text="From safety compliance to environmental management, Worldison provides end-to-end solutions that keep your operations running safely and efficiently." />
          <div className="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {ordered(services, SERVICE_ORDER).map((s) => <ServiceCard key={s.slug} s={s} />)}
          </div>
          <div className="mt-10 text-center"><Link to="/services" className={btn.outline}>View All Services <ArrowRight className="size-4" /></Link></div>
        </Container>
      </section>

      {/* Industries */}
      <section className="bg-muted/60 py-24">
        <Container>
          <SectionHeading eyebrow={<Eyebrow>Industries Served</Eyebrow>} title="Trusted across diverse sectors"
            text="We understand the unique compliance, safety, and operational challenges of each industry we serve." />
          <div className="mt-12 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-8">
            {homeIndustries.map(([slug, label]) => {
              const Icon = industryIcons[slug]!;
              return (
                <Link key={slug} to="/industries" className="flex flex-col items-center gap-3 rounded-xl border border-border bg-card p-5 text-center text-xs font-medium text-muted-foreground shadow-xs hover:border-accent/50">
                  <span className="flex size-10 items-center justify-center rounded-lg bg-muted text-foreground"><Icon className="size-5" /></span>{label}
                </Link>
              );
            })}
          </div>
          <div className="mt-10 flex flex-wrap justify-center gap-3">
            <Link to="/industries" className={btn.outline}>View All Industries <ArrowRight className="size-4" /></Link>
            <Link to="/locations" className={btn.outline}>Locations We Serve <ArrowRight className="size-4" /></Link>
            <Link to="/knowledge-centre" className={btn.outline}>Knowledge Centre <ArrowRight className="size-4" /></Link>
          </div>
        </Container>
      </section>

      {/* Why */}
      <section className="py-24">
        <Container>
          <SectionHeading eyebrow={<Eyebrow>Why Worldison</Eyebrow>} title="A partner invested in your operational excellence" />
          <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {why.map((w) => <FeatureCard key={w.title} {...w} />)}
          </div>
        </Container>
      </section>

      {/* Academy */}
      <section className="bg-brand-dark py-20 text-brand-dark-foreground">
        <Container className="grid items-center gap-12 lg:grid-cols-2">
          <div>
            <Pill icon={GraduationCap} dark>Worldison Academy</Pill>
            <h2 className="mt-4 text-4xl font-bold">Professional training that builds real careers</h2>
            <p className="mt-4 text-brand-dark-foreground/80">Worldison Academy is a complete digital training platform offering HSE, safety, and professional development courses. Register online, complete your training, and receive a verifiable digital certificate.</p>
            <ul className="mt-6 space-y-2.5 text-sm">
              {academyPoints.map((p) => <li key={p} className="flex items-center gap-2"><CheckCircle2 className="size-4 text-accent" />{p}</li>)}
            </ul>
            <div className="mt-8 flex flex-wrap gap-3">
              <Link to="/academy" className={`${btn.green} px-8`}>Browse Courses <ArrowRight className="size-4" /></Link>
              <Link to="/register" className={`${btn.ghostDark} px-8`}><GraduationCap className="size-4" />Get Started</Link>
            </div>
          </div>
          <div className="space-y-4 text-foreground" aria-live="polite">
            {loading ? <p className="text-sm text-brand-dark-foreground/75">Loading current courses…</p> : null}
            {error ? <p role="alert" className="text-sm text-brand-dark-foreground/75">Course catalogue is temporarily unavailable.</p> : null}
            {!loading && !error && courses.length === 0 ? <p className="text-sm text-brand-dark-foreground/75">No courses are available right now.</p> : null}
            {courses.slice(0, 3).map((c) => <CourseCard key={c.id} c={c} />)}
          </div>
        </Container>
      </section>

      {/* CTA */}
      <section className="py-24">
        <Container className="max-w-5xl">
          <div className="cta-green rounded-2xl px-6 py-16 text-center text-accent-foreground shadow-lg">
            <Briefcase className="mx-auto size-10" />
            <h2 className="mt-6 text-3xl font-bold sm:text-4xl">Ready to work with a partner who delivers?</h2>
            <p className="mx-auto mt-4 max-w-xl opacity-90">Tell us about your project or service requirement. Our team will respond within one business day with a tailored proposal.</p>
            <div className="mt-8 flex flex-wrap justify-center gap-3">
              <Link to="/request-service" search={{ service: undefined }} className={`${btn.dark} px-8`}>Request a Service <ArrowRight className="size-4" /></Link>
              <Link to="/contact" className="inline-flex items-center rounded-md bg-accent-foreground/15 px-8 py-2.5 text-sm font-semibold hover:bg-accent-foreground/25">Contact Us</Link>
            </div>
          </div>
        </Container>
      </section>
    </>
  );
}
