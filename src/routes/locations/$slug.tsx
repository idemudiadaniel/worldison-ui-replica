import { createFileRoute, Link, notFound } from "@tanstack/react-router";
import { MapPin } from "lucide-react";
import { RequestBox } from "@/components/site/RequestBox";
import { CheckItem, Container, PageHero, Pill } from "@/components/site/ui";
import { locations } from "@/lib/content";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/locations/$slug")({
  loader: ({ params }) => {
    const item = locations.find((s) => s.slug === params.slug);
    if (!item) throw notFound();
    return item;
  },
  head: ({ loaderData }) => loaderData ? pageHead(`${loaderData.title} — Worldison`, loaderData.subtitle) : { meta: [{ title: "Location — Worldison" }, { name: "robots", content: "noindex" }] },
  component: LocationDetail,
  notFoundComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">Location not found</h1></Container>,
  errorComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">This page didn't load</h1></Container>,
});

function LocationDetail() {
  const d = Route.useLoaderData();
  return (
    <>
      <PageHero crumbs={[{ label: "Home", to: "/" }, { label: "Locations", to: "/locations" }, { label: d.title }]} icon={MapPin}
        badge={<Pill dark>{d.region}</Pill>} title={d.title} subtitle={d.subtitle} />
      <section className="py-16">
        <Container className="grid gap-10 lg:grid-cols-[1fr_380px]">
          <div className="min-w-0">
            <h2 className="text-2xl font-bold">{d.aboutHeading}</h2>
            <div className="mt-4 space-y-4 leading-relaxed text-muted-foreground">{d.about.map((p, i) => <p key={i}>{p}</p>)}</div>
            <h2 className="mt-10 text-2xl font-bold">{d.servicesHeading}</h2>
            <div className="mt-5 grid gap-3 sm:grid-cols-2">{d.services.map((s) => <CheckItem key={s}>{s}</CheckItem>)}</div>
            <h2 className="mt-10 text-2xl font-bold">{d.industriesHeading}</h2>
            <div className="mt-5 flex flex-wrap gap-2">
              {d.industries.map((s) => <Link key={s} to="/industries" className="rounded-full bg-muted px-3 py-1.5 text-sm font-medium text-foreground hover:bg-accent-soft">{s}</Link>)}
            </div>
          </div>
          <RequestBox heading={d.ctaHeading} text={d.ctaText} href={d.quoteHref} />
        </Container>
      </section>
    </>
  );
}
