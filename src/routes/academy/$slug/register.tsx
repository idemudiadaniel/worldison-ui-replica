import { createFileRoute, notFound } from "@tanstack/react-router";
import { useState } from "react";
import { ArrowRight, Clock, CreditCard, GraduationCap, Lock, Users } from "lucide-react";
import { Field, inputCls } from "@/components/site/Field";
import { Container, btn } from "@/components/site/ui";
import { courses } from "@/lib/content";
import { pageHead } from "@/lib/site";
import { cn } from "@/lib/utils";
import { toast } from "sonner";

export const Route = createFileRoute("/academy/$slug/register")({
  loader: ({ params }) => {
    const c = courses.find((s) => s.slug === params.slug);
    if (!c) throw notFound();
    return c;
  },
  head: ({ loaderData }) => loaderData ? pageHead(`Register — ${loaderData.title}`, `Register for ${loaderData.title}`) : { meta: [{ title: "Register — Worldison Academy" }, { name: "robots", content: "noindex" }] },
  component: RegisterCourse,
  notFoundComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">Course not found</h1></Container>,
  errorComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">This page didn't load</h1></Container>,
});

function RegisterCourse() {
  const c = Route.useLoaderData();
  const [method, setMethod] = useState<"Paystack" | "Stripe">("Paystack");
  return (
    <>
      <section className="hero-grid text-brand-dark-foreground">
        <Container className="py-14"><h1 className="text-4xl font-extrabold">Register for this course</h1><p className="mt-3 text-brand-dark-foreground/80">{c.title}</p></Container>
      </section>
      <Container className="grid max-w-4xl gap-6 py-12 md:grid-cols-[1fr_220px]">
        <form className="rounded-xl border border-border bg-card p-8 shadow-xs" onSubmit={(e) => { e.preventDefault(); toast("Frontend preview only — payment is handled by your backend."); }}>
          <h2 className="text-xl font-bold">Your details</h2>
          <div className="mt-6 space-y-4">
            <Field label="Full Name *"><input required className={inputCls} /></Field>
            <div className="grid gap-4 sm:grid-cols-2">
              <Field label="Email *"><input type="email" required className={inputCls} /></Field>
              <Field label="Phone *"><input required className={inputCls} /></Field>
            </div>
            <Field label="Company (optional)"><input className={inputCls} /></Field>
          </div>
          <div className="mt-6 border-t border-border pt-5">
            <p className="text-sm font-medium">Payment Method</p>
            <div className="mt-2 grid grid-cols-2 gap-3">
              {(["Paystack", "Stripe"] as const).map((m) => (
                <button type="button" key={m} onClick={() => setMethod(m)}
                  className={cn("flex items-center gap-2 rounded-lg border px-4 py-3 text-sm font-medium", method === m ? "border-accent bg-success-soft text-foreground" : "border-border text-muted-foreground")}>
                  <CreditCard className="size-4" />{m}
                </button>
              ))}
            </div>
          </div>
          <button type="submit" className={`${btn.green} mt-5 w-full`}>Proceed to Payment <ArrowRight className="size-4" /></button>
          <p className="mt-3 flex items-center justify-center gap-1.5 text-xs text-muted-foreground"><Lock className="size-3" />Secure payment powered by {method}</p>
        </form>
        <aside className="h-fit rounded-xl border border-border bg-card p-5 shadow-xs">
          <p className="text-xs font-semibold tracking-wider text-muted-foreground uppercase">Order Summary</p>
          <h4 className="mt-3 font-heading font-bold">{c.title}</h4>
          <ul className="mt-4 space-y-2.5 text-sm text-muted-foreground">
            <li className="flex items-center gap-2"><Clock className="size-4 text-accent" />{c.duration}</li>
            <li className="flex items-center gap-2"><GraduationCap className="size-4 text-accent" />{c.level}</li>
            <li className="flex items-center gap-2"><Users className="size-4 text-accent" />{c.seats} seats left</li>
          </ul>
          <div className="mt-4 flex items-center justify-between border-t border-border pt-4"><span className="text-sm text-muted-foreground">Course fee</span><span className="font-heading text-2xl font-bold">{c.fee}</span></div>
        </aside>
      </Container>
    </>
  );
}
