import { createFileRoute, Link } from "@tanstack/react-router";
import { useState } from "react";
import { Calendar } from "lucide-react";
import { FilterPills } from "@/components/site/FilterPills";
import { Container, PageHero } from "@/components/site/ui";
import { articles, splitArticleMeta } from "@/lib/content";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/knowledge-centre/")({
  head: () => pageHead("Knowledge Centre — Worldison", "Practical guides and expert insights on pest control, cleaning, HSE, fire safety, environmental services and facility management."),
  component: KnowledgeCentre,
});

const CATS = ["All", "Recent Jobs", "Pest Control", "Cleaning", "HSE", "Fire Safety", "Environmental Services", "Facility Management"];
const excerpt = (body: string) => body.replace(/!\[[^\]]*\]\([^)]*\)/g, "").replace(/[#*\\]/g, "").replace(/\s+/g, " ").trim();

function KnowledgeCentre() {
  const [cat, setCat] = useState("All");
  const list = articles.filter((a) => cat === "All" || a.category === cat);
  return (
    <>
      <PageHero crumbs={[{ label: "Home", to: "/" }, { label: "Knowledge Centre" }]} title="Knowledge Centre"
        subtitle="Practical guides and expert insights on pest control, cleaning, HSE, fire safety, environmental services and facility management — answering real customer questions." />
      <section className="py-16">
        <Container>
          <FilterPills options={CATS} value={cat} onChange={setCat} />
          {list.length === 0 ? (
            <p className="mt-16 text-center text-muted-foreground">No articles in this category yet.</p>
          ) : (
            <div className="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {list.map((a) => (
                <Link key={a.slug} to="/knowledge-centre/$slug" params={{ slug: a.slug }} className="flex flex-col overflow-hidden rounded-xl border border-border bg-card shadow-xs hover:shadow-md">
                  <img src={a.image} alt={a.title} loading="lazy" className="h-44 w-full object-cover" />
                  <div className="flex flex-1 flex-col p-6">
                    <span className="w-fit rounded-md bg-accent-soft px-2 py-0.5 text-xs font-semibold text-accent">{a.category}</span>
                    <h3 className="mt-3 font-bold text-foreground">{a.title}</h3>
                    <p className="mt-2 line-clamp-4 flex-1 text-sm text-muted-foreground">{excerpt(a.body)}</p>
                    <p className="mt-4 flex items-center gap-1.5 text-xs text-muted-foreground"><Calendar className="size-3.5" />{splitArticleMeta(a.meta).date}</p>
                  </div>
                </Link>
              ))}
            </div>
          )}
        </Container>
      </section>
    </>
  );
}
