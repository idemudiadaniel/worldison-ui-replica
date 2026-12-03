import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowLeft } from "lucide-react";
import { Container, Prose } from "@/components/site/ui";
import { legal } from "@/lib/content";
import { pageHead } from "@/lib/site";

const doc = legal["privacy-policy"];
export const Route = createFileRoute("/privacy-policy")({
  head: () => pageHead(`${doc.title} — Worldison`, doc.title),
  component: () => (
    <>
      <section className="bg-brand-dark text-brand-dark-foreground"><Container className="max-w-4xl py-14"><h1 className="text-4xl font-extrabold">{doc.title}</h1><p className="mt-3 text-sm text-brand-dark-foreground/70">{doc.updated}</p></Container></section>
      <Container className="max-w-4xl py-12">
        <Link to="/" className="inline-flex items-center gap-1.5 text-sm text-accent"><ArrowLeft className="size-4" />Back to home</Link>
        <Prose className="mt-8">{doc.body}</Prose>
      </Container>
    </>
  ),
});
