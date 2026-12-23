import { createFileRoute, Link } from "@tanstack/react-router";
import { useState } from "react";
import { ArrowRight } from "lucide-react";
import { ServiceCard } from "@/components/site/cards";
import { FilterPills } from "@/components/site/FilterPills";
import { Container, PageHero, Pill, btn } from "@/components/site/ui";
import { ordered, services, SERVICE_ORDER } from "@/lib/content";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/services/")({
  head: () => pageHead("Services — Worldison", "Eight integrated service areas covering everything from HSE and environmental management to security, training, and equipment supply."),
  component: ServicesPage,
});

// Filter label -> service tag shown on the detail page.
const FILTERS: Record<string, string> = {
  "HSE & Safety": "HSE & Safety", Environmental: "Environmental", Cleaning: "Cleaning", "Fumigation & Pest Control": "Fumigation & Pest Control",
  Security: "Security", Training: "Training", Consultancy: "Consultancy", "Equipment & PPE": "Equipment & PPE",
};

function ServicesPage() {
  const [filter, setFilter] = useState("All");
  const list = ordered(services, SERVICE_ORDER).filter((s) => filter === "All" || s.tag === FILTERS[filter]);
  return (
    <>
      <PageHero center badge={<Pill dark>Our Services</Pill>} title="Comprehensive solutions for safe, compliant operations"
        subtitle="Eight integrated service areas covering everything from HSE and environmental management to security, training, and equipment supply." />
      <section className="py-16">
        <Container>
          <div className="flex justify-center"><FilterPills options={["All", ...Object.keys(FILTERS)]} value={filter} onChange={setFilter} size="sm" /></div>
          <div className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">{list.map((s) => <ServiceCard key={s.slug} s={s} />)}</div>
        </Container>
      </section>
      <section className="bg-muted/60 py-20 text-center">
        <Container className="max-w-2xl">
          <h2 className="text-3xl font-bold">Need a service not listed here?</h2>
          <p className="mt-4 text-muted-foreground">We offer bespoke solutions tailored to your specific operational requirements. Get in touch to discuss your needs.</p>
          <Link to="/request-service" search={{ service: undefined } className={`${btn.green} mt-8 px-8`}>Request a Service <ArrowRight className="size-4" /></Link>
        </Container>
      </section>
    </>
  );
}
