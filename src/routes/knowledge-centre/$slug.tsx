import { createFileRoute, notFound } from "@tanstack/react-router";
import { Calendar, User } from "lucide-react";
import { Container, PageHero, Pill, Prose } from "@/components/site/ui";
import { articles, splitArticleMeta } from "@/lib/content";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/knowledge-centre/$slug")({
  loader: ({ params }) => {
    const a = articles.find((s) => s.slug === params.slug);
    if (!a) throw notFound();
    return a;
  },
  head: ({ loaderData }) => loaderData
    ? { meta: [...pageHead(`${loaderData.title} — Worldison`, loaderData.title).meta, { property: "og:image", content: loaderData.image }, { name: "twitter:image", content: loaderData.image }] }
    : { meta: [{ title: "Article — Worldison" }, { name: "robots", content: "noindex" }] },
  component: ArticlePage,
  notFoundComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">Article not found</h1></Container>,
  errorComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">This page didn't load</h1></Container>,
});

function ArticlePage() {
  const a = Route.useLoaderData();
  const { author, date } = splitArticleMeta(a.meta);
  // The original shows the text before the first sub-heading as a highlighted lead block.
  const cut = a.body.search(/^#{2,4} /m);
  const lead = cut > 0 ? a.body.slice(0, cut) : "";
  const rest = cut > 0 ? a.body.slice(cut) : a.body;
  return (
    <>
      <section className="hero-grid text-brand-dark-foreground">
        <Container className="max-w-3xl py-16">
          <nav className="flex flex-wrap gap-2 text-sm text-brand-dark-foreground/80"><a href="/">Home</a>/<a href="/knowledge-centre">Knowledge Centre</a>/<span className="text-accent">{a.title}</span></nav>
          <div className="mt-6"><Pill dark>{a.category}</Pill></div>
          <h1 className="mt-3 text-3xl font-extrabold sm:text-4xl">{a.title}</h1>
          <div className="mt-4 flex gap-5 text-sm text-brand-dark-foreground/80">
            {author && <span className="flex items-center gap-1.5"><User className="size-4" />{author}</span>}
            <span className="flex items-center gap-1.5"><Calendar className="size-4" />{date}</span>
          </div>
        </Container>
      </section>
      <Container className="max-w-3xl py-16">
        <img src={a.image} alt={a.title} className="max-h-96 w-full rounded-2xl object-cover" />
        {lead && <div className="mt-8 border-l-4 border-accent pl-4"><Prose className="text-lg [&_p]:inline [&_p]:after:content-['_']">{lead}</Prose></div>}
        <Prose className="mt-8">{rest}</Prose>
      </Container>
    </>
  );
}
