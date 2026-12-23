import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowRight, MapPin, Phone } from "lucide-react";
import { DirectoryCard } from "@/components/site/DirectoryCard";
import { Container, PageHero, btn } from "@/components/site/ui";
import { locations, LOCATION_ORDER, ordered } from "@/lib/content";
import { PHONE, PHONE_HREF, pageHead } from "@/lib/site";

export const Route = createFileRoute("/locations/")({
  head: () => pageHead("Locations We Serve — Worldison", "Worldison delivers integrated professional services across Edo State, Delta State and the wider South-South Nigeria region."),
  component: () => (
    <>
      <PageHero crumbs={[{ label: "Home", to: "/" }, { label: "Locations" }]} title="Locations We Serve"
        subtitle="Worldison delivers integrated professional services across Edo State, Delta State and the wider South-South Nigeria region. Explore the locations we cover." />
      <section className="py-16">
        <Container>
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {ordered(locations, LOCATION_ORDER).map((l) => (
              <DirectoryCard key={l.slug} to="/locations/$slug" slug={l.slug} icon={MapPin} title={l.title} text={l.subtitle} cta="Explore services" />
            ))}
          </div>
          <div className="cta-green mt-12 rounded-2xl px-6 py-14 text-center text-accent-foreground">
            <h2 className="text-2xl font-bold">Don't see your location?</h2>
            <p className="mx-auto mt-3 max-w-lg opacity-90">We may still be able to help. Contact us to confirm service availability in your area.</p>
            <div className="mt-6 flex flex-wrap justify-center gap-3">
              <Link to="/request-service" search={{ service: undefined }} className={`${btn.dark} px-8`}>Request a Service <ArrowRight className="size-4" /></Link>
              <a href={PHONE_HREF} className="inline-flex items-center gap-2 rounded-md bg-accent-foreground/15 px-8 py-2.5 text-sm font-semibold"><Phone className="size-4" />{PHONE}</a>
            </div>
          </div>
        </Container>
      </section>
    </>
  ),
});
