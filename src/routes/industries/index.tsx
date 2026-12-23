import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowRight } from "lucide-react";
import { DirectoryCard } from "@/components/site/DirectoryCard";
import { industryIcons } from "@/components/site/icons";
import { Container, PageHero, btn } from "@/components/site/ui";
import { industries, INDUSTRY_ORDER, ordered } from "@/lib/content";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/industries/")({
  head: () => pageHead("Industries We Serve — Worldison", "We understand the unique compliance, safety, and operational challenges of each industry we serve."),
  component: () => (
    <>
      <PageHero crumbs={[{ label: "Home", to: "/" }, { label: "Industries" }]} title="Industries We Serve"
        subtitle="We understand the unique compliance, safety, and operational challenges of each industry we serve. Explore how Worldison supports your sector." />
      <section className="py-16">
        <Container>
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {ordered(industries, INDUSTRY_ORDER).map((i) => (
              <DirectoryCard key={i.slug} to="/industries/$slug" slug={i.slug} icon={industryIcons[i.slug]!} title={i.title} text={i.subtitle} cta="Learn more" />
            ))}
          </div>
          <div className="mt-16 text-center">
            <h2 className="text-2xl font-bold">Need a service for your industry?</h2>
            <p className="mt-3 text-muted-foreground">Tell us about your operational requirements and we'll tailor a solution.</p>
            <Link to="/request-service" search={{ service: undefined }} className={`${btn.green} mt-6 px-8`}>Request a Service <ArrowRight className="size-4" /></Link>
          </div>
        </Container>
      </section>
    </>
  ),
});
