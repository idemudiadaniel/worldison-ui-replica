import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowRight, Briefcase } from "lucide-react";
import { Container, PageHero, btn } from "@/components/site/ui";
import { pageHead } from "@/lib/site";
export const Route = createFileRoute("/projects")({
  head: () => pageHead("Projects & Case Studies — Worldison", "Real work delivered for real clients."),
  component: () => (
    <>
      <PageHero crumbs={[{ label: "Home", to: "/" }, { label: "Projects" }]} title="Projects & Case Studies" subtitle="Real work delivered for real clients. Where client confidentiality permits, we share project details, scope, and outcomes." />
      <Container className="py-16">
        <div className="rounded-xl border border-dashed border-border bg-card p-12 text-center">
          <Briefcase className="mx-auto size-10 text-muted-foreground" />
          <p className="mt-4 font-semibold">Project case studies are being prepared.</p>
          <p className="mt-2 text-sm text-muted-foreground">We respect client confidentiality and only publish projects with permission. <Link to="/request-service" search={{ service: undefined }} className="text-accent">Request a service</Link> to start yours.</p>
        </div>
        <div className="mt-16 text-center">
          <h2 className="text-2xl font-bold">Have a project in mind?</h2>
          <p className="mt-3 text-muted-foreground">Let's discuss how Worldison can support your next project with integrated professional services.</p>
          <Link to="/request-service" search={{ service: undefined }} className={`${btn.green} mt-6 px-8`}>Request a Service <ArrowRight className="size-4" /></Link>
        </div>
      </Container>
    </>
  ),
});
