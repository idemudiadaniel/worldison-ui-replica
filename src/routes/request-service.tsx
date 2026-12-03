import { createFileRoute } from "@tanstack/react-router";
import { Send } from "lucide-react";
import { toast } from "sonner";
import { Field, inputCls } from "@/components/site/Field";
import { Container, PageHero, btn } from "@/components/site/ui";
import { SERVICE_OPTIONS, pageHead } from "@/lib/site";

export const Route = createFileRoute("/request-service")({
  validateSearch: (s: Record<string, unknown>) => ({ service: typeof s["service"] === "string" ? (s["service"] as string) : undefined }),
  head: () => pageHead("Request a Service — Worldison", "Tell us about your project or service requirement."),
  component: RequestService,
});

function RequestService() {
  const { service } = Route.useSearch();
  return (
    <>
      <PageHero title="Request a Service" subtitle="Tell us about your project or service requirement. Our team will review your request and respond within one business day with a tailored proposal." />
      <Container className="max-w-3xl py-16">
        <form className="space-y-4 rounded-xl border border-border bg-card p-8 shadow-xs" onSubmit={(e) => { e.preventDefault(); toast("Frontend preview only — requests are handled by your backend."); }}>
          <Field label="Service Required *">
            <select required defaultValue={service && SERVICE_OPTIONS.includes(service) ? service : ""} className={inputCls}>
              <option value="" disabled>Select a service</option>
              {SERVICE_OPTIONS.map((o) => <option key={o}>{o}</option>)}
            </select>
          </Field>
          <div className="grid gap-4 sm:grid-cols-2">
            <Field label="Company Name"><input className={inputCls} /></Field>
            <Field label="Contact Name *"><input required className={inputCls} /></Field>
            <Field label="Email *"><input type="email" required className={inputCls} /></Field>
            <Field label="Phone *"><input required className={inputCls} /></Field>
            <Field label="Location / Site"><input className={inputCls} /></Field>
            <Field label="Preferred Date"><input type="date" className={inputCls} /></Field>
          </div>
          <Field label="Urgency"><select className={inputCls}><option>Standard</option><option>Priority</option><option>Emergency</option></select></Field>
          <Field label="Project Description *"><textarea required rows={4} placeholder="Describe your project, scope, and any specific requirements..." className={`${inputCls} h-auto py-2`} /></Field>
          <button type="submit" className={`${btn.green} w-full`}>Submit Request <Send className="size-4" /></button>
        </form>
      </Container>
    </>
  );
}
