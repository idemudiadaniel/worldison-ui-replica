import { createFileRoute, notFound } from "@tanstack/react-router";
import { CheckCircle2 } from "lucide-react";
import { RequestBox } from "@/components/site/RequestBox";
import { serviceIcons } from "@/components/site/icons";
import { Container, PageHero, Pill, Prose } from "@/components/site/ui";
import { services } from "@/lib/content";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/services/$slug")({
  loader: ({ params }) => {
    const service = services.find((s) => s.slug === params.slug);
    if (!service) throw notFound();
    return service;
  },
  head: ({ loaderData }) => loaderData
    ? { ...pageHead(`${loaderData.title} — Worldison`, loaderData.subtitle), meta: [...pageHead(`${loaderData.title} — Worldison`, loaderData.subtitle).meta, { property: "og:image", content: loaderData.image }, { name: "twitter:image", content: loaderData.image }] }
    : { meta: [{ title: "Service — Worldison" }, { name: "robots", content: "noindex" }] },
  component: ServiceDetail,
  notFoundComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">Service not found</h1></Container>,
  errorComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">This page didn't load</h1></Container>,
});

function ServiceDetail() {
  const s = Route.useLoaderData();
  const Icon = serviceIcons[s.slug] ?? serviceIcons["hse-safety"]!;
  return (
    <>
      <PageHero crumbs={[{ label: "Home", to: "/" }, { label: "Services", to: "/services" }, { label: s.title }]}
        icon={Icon} badge={<Pill dark>{s.tag}</Pill>} title={s.title} subtitle={s.subtitle} />
      <section className="py-16">
        <Container>
          <img src={s.image} alt={s.title} className="h-64 w-full rounded-2xl object-cover shadow-sm sm:h-96" />
          <div className="mt-12 grid gap-10 lg:grid-cols-[1fr_380px]">
            <div className="min-w-0">
              <h2 className="text-2xl font-bold">Overview</h2>
              <Prose className="mt-4">{s.overview}</Prose>
              <h2 className="mt-12 text-2xl font-bold">What's Included</h2>
              {s.included ? (
                <>
                  <p className="mt-3 text-muted-foreground">{s.includedIntro}</p>
                  <div className="mt-6 space-y-5">
                    {s.included.map((it, i) => (
                      <div key={i} className="grid overflow-hidden rounded-xl border border-border bg-card shadow-xs sm:grid-cols-[265px_1fr]">
                        <div className="relative h-48">
                          <img src={it.image} alt={it.title} loading="lazy" className="size-full object-cover" />
                          <span className="absolute top-3 left-3 flex size-7 items-center justify-center rounded-md bg-accent text-xs font-bold text-accent-foreground">{i + 1}</span>
                        </div>
                        <div className="p-6">
                          <h3 className="flex items-center gap-3 font-bold"><CheckCircle2 className="size-5 shrink-0 text-accent" />{it.title}</h3>
                          <p className="mt-3 text-sm text-muted-foreground">{it.description}</p>
                        </div>
                      </div>
                    ))}
                  </div>
                </>
              ) : (
                <div className="mt-6 grid gap-3 sm:grid-cols-2">
                  {s.includedList?.map((t) => (
                    <div key={t} className="flex items-center gap-3 rounded-lg border border-border bg-card px-4 py-3 text-sm font-medium"><CheckCircle2 className="size-5 shrink-0 text-accent" />{t}</div>
                  ))}
                </div>
              )}
            </div>
            <RequestBox heading="Request this service" text="Tell us about your requirements and our team will respond within one business day." href={s.quoteHref} />
          </div>
        </Container>
      </section>
    </>
  );
}
