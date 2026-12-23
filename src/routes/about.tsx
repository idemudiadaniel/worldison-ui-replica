import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowRight, CheckCircle2, Globe, ShieldCheck, Target, Zap } from "lucide-react";
import { Container, Eyebrow, FeatureCard, PageHero, Pill, SectionHeading, btn } from "@/components/site/ui";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/about")({
  head: () => pageHead("About Worldison", "A technology-driven organisation built on safety, service, and trust."),
  component: About,
});

const stats = [["15+", "Years"], ["500+", "Projects"], ["1,200+", "Trained"], ["50+", "Clients"]];
const values = [
  { icon: ShieldCheck, title: "Safety First", text: "We never compromise on safety — for our team, our clients, or the communities we serve." },
  { icon: Target, title: "Excellence", text: "We pursue the highest standard in every engagement, regardless of scale or scope." },
  { icon: Globe, title: "Responsibility", text: "We take ownership of our environmental and social impact in everything we do." },
  { icon: Zap, title: "Innovation", text: "We continuously invest in technology and methods that deliver better outcomes." },
];
const milestones = [
  ["2016", "Founded", "Worldison established as an HSE consultancy in Port Harcourt."],
  ["2014", "Service Expansion", "Expanded into environmental services, cleaning, and fumigation."],
  ["2018", "Academy Launched", "Worldison Academy began offering professional training programmes."],
  ["2021", "Nationwide Operations", "Extended operations across all major Nigerian industrial hubs."],
  ["2026", "Digital Transformation", "Launched the integrated digital ecosystem connecting all services."],
];

function About() {
  return (
    <>
      <PageHero badge={<Pill dark>About Worldison</Pill>} title="A technology-driven organisation built on safety, service, and trust"
        subtitle="Worldison is an integrated services company operating across HSE, environmental, cleaning, fumigation, security, training, consultancy, and equipment supply — unified by a single digital ecosystem." />
      <section className="py-24">
        <Container className="grid items-center gap-12 lg:grid-cols-2">
          <div>
            <Eyebrow>Our Story</Eyebrow>
            <h2 className="mt-4 text-3xl font-bold sm:text-4xl">From a safety consultancy to an integrated digital ecosystem</h2>
            <div className="mt-6 space-y-4 text-muted-foreground">
              <p>Worldison began as a specialist HSE consultancy, helping organisations in the oil and gas sector achieve compliance and build safer workplaces. Over the years, we grew into a multi-service organisation as our clients asked us to take on more of their operational challenges.</p>
              <p>Today, Worldison operates across eight service areas, serving clients in oil and gas, manufacturing, construction, healthcare, and more. We have trained over 1,200 professionals through Worldison Academy and completed more than 500 projects nationwide.</p>
              <p>In 2026, we launched our digital ecosystem — a unified platform that connects our corporate website, customer portal, academy, and certificate verification into one integrated environment.</p>
            </div>
          </div>
          <div className="grid grid-cols-2 gap-4">
            {stats.map(([n, l]) => (
              <div key={l} className="rounded-xl border border-border bg-card p-8 text-center shadow-xs"><p className="font-heading text-4xl font-bold text-accent">{n}</p><p className="mt-1 text-sm text-muted-foreground">{l}</p></div>
            ))}
          </div>
        </Container>
      </section>
      <section className="bg-muted/60 py-24">
        <Container>
          <SectionHeading eyebrow={<Eyebrow>Our Values</Eyebrow>} title="The principles that guide everything we do" />
          <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">{values.map((v) => <FeatureCard key={v.title} {...v} />)}</div>
        </Container>
      </section>
      <section className="py-24">
        <Container className="max-w-3xl">
          <SectionHeading eyebrow={<Eyebrow>Our Journey</Eyebrow>} title="Milestones along the way" />
          <ol className="relative mt-12 space-y-6 border-l border-border pl-10">
            {milestones.map(([y, t, d]) => (
              <li key={t} className="relative">
                <span className="absolute top-0 -left-[3.05rem] flex size-8 items-center justify-center rounded-full bg-accent text-accent-foreground"><CheckCircle2 className="size-4" /></span>
                <div className="rounded-xl border border-border bg-card p-5 shadow-xs">
                  <p className="text-sm font-bold text-accent">{y}</p><h3 className="mt-1 font-bold">{t}</h3><p className="mt-1 text-sm text-muted-foreground">{d}</p>
                </div>
              </li>
            ))}
          </ol>
        </Container>
      </section>
      <section className="pb-24">
        <Container className="max-w-5xl">
          <div className="cta-green rounded-2xl px-6 py-14 text-center text-accent-foreground">
            <h2 className="text-3xl font-bold">Partner with a team that delivers</h2>
            <p className="mt-3 opacity-90">Let's discuss how Worldison can support your operations.</p>
            <div className="mt-8 flex flex-wrap justify-center gap-3">
              <Link to="/request-service" search={{ service: undefined }} className={`${btn.dark} px-8`}>Request a Service <ArrowRight className="size-4" /></Link>
              <Link to="/contact" className="inline-flex items-center rounded-md bg-accent-foreground/15 px-8 py-2.5 text-sm font-semibold">Contact Us</Link>
            </div>
          </div>
        </Container>
      </section>
    </>
  );
}
