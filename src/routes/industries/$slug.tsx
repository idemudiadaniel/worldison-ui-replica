import { createFileRoute, Link, notFound } from "@tanstack/react-router";
import { RequestBox } from "@/components/site/RequestBox";
import { industryIcons } from "@/components/site/icons";
import { CheckItem, Container, PageHero, btn } from "@/components/site/ui";
import { industries } from "@/lib/content";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/industries/$slug")({
  loader: ({ params }) => {
    const item = industries.find((s) => s.slug === params.slug);
    if (!item) throw notFound();
    return item;
  },
  head: ({ loaderData }) => loaderData ? pageHead(`${loaderData.title} — Worldison`, loaderData.subtitle) : { meta: [{ title: "Industry — Worldison" }, { name: "robots", content: "noindex" }] },
  component: IndustryDetail,
  notFoundComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">Industry not found</h1></Container>,
  errorComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">This page didn't load</h1></Container>,
});

function IndustryDetail() {
  const d = Route.useLoaderData();
  return (
    <>
      <PageHero crumbs={[{ label: "Home", to: "/" }, { label: "Industries", to: "/industries" }, { label: d.title }]} icon={industryIcons[d.slug]!} title={d.title} subtitle={d.subtitle} />
      <section className="py-16">
        <Container className="grid gap-10 lg:grid-cols-[1fr_380px]">
          <div className="min-w-0">
            <h2 className="text-2xl font-bold">{d.aboutHeading}</h2>
            <div className="mt-4 space-y-4 leading-relaxed text-muted-foreground">{d.about.map((p, i) => <p key={i}>{p}</p>)}</div>
            <h2 className="mt-10 text-2xl font-bold">{d.servicesHeading}</h2>
            <div className="mt-5 grid gap-3 sm:grid-cols-2">{d.services.map((s) => <Link key={s} to="/services"><CheckItem>{s}</CheckItem></Link>)}</div>
            <div className="mt-8 flex flex-wrap gap-3">
              <Link to="/services" className={`${btn.outline} px-4 py-2`}>View All Services</Link>
              <Link to="/locations" className={`${btn.outline} px-4 py-2`}>View Locations</Link>
            </div>
          </div>
          <RequestBox heading={d.ctaHeading} text={d.ctaText} href={d.quoteHref} contact="button" />
        </Container>
      </section>
    </>
  );
}
