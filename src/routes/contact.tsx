import { createFileRoute, Link } from "@tanstack/react-router";
import { Bot, Clock, Mail, MapPin, MessageCircle, Phone, Send } from "lucide-react";
import { toast } from "sonner";
import { Field, inputCls } from "@/components/site/Field";
import { SocialIcon } from "@/components/site/SocialIcon";
import { Container, IconTile, PageHero, btn } from "@/components/site/ui";
import { SOCIALS, pageHead } from "@/lib/site";

export const Route = createFileRoute("/contact")({
  head: () =>
    pageHead(
      "Contact — Worldison",
      "Have a question or need more information? Our team is ready to help.",
    ),
  component: Contact,
});

const info = [
  {
    icon: MapPin,
    title: "Visit Us",
    lines: ["197 Ugbowo Lagos Road", "Opp Union Bank, Benin City"],
  },
  { icon: Phone, title: "Call Us", lines: ["+234 813 082 6625"] },
  { icon: Mail, title: "Email Us", lines: ["info@worldison.org"] },
  {
    icon: Clock,
    title: "Working Hours",
    lines: ["Mon - Fri: 8:00 - 18:00", "24/7 Emergency Response"],
  },
];
const specific = [
  ["Request a Service", "Submit a service request and get a quote.", "/request-service"],
  ["Browse Training Courses", "Explore courses at Worldison Academy.", "/academy"],
  ["Verify a Certificate", "Check the validity of a Worldison certificate.", "/verify-certificate"],
] as const;

function Contact() {
  async function submitContactMessage(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = event.currentTarget;
    const submitted = new FormData(form);
    const body = new URLSearchParams();
    for (const field of ["name", "email", "subject", "message"] as const) {
      const value = submitted.get(field);
      if (typeof value === "string") body.set(field, value);
    }

    try {
      const response = await fetch("/forms/contact.php", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body,
      });
      const result = (await response.json()) as { status?: string; message?: string };
      if (!response.ok || result.status !== "success") {
        throw new Error(result.message || `Request failed (${response.status})`);
      }

      toast.success(result.message || "Your message has been sent.");
      form.reset();
    } catch (error) {
      toast.error(error instanceof Error ? error.message : "Unable to send your message.");
    }
  }

  return (
    <>
      <PageHero
        center
        title="Get in touch"
        subtitle="Have a question or need more information? Our team is ready to help."
      />
      <section className="py-16">
        <Container>
          <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {info.map((i) => (
              <div
                key={i.title}
                className="flex flex-col items-center rounded-xl border border-border bg-card p-6 text-center shadow-xs"
              >
                <IconTile icon={i.icon} className="size-12" />
                <h3 className="mt-4 text-sm font-bold">{i.title}</h3>
                {i.lines.map((l) => (
                  <p key={l} className="text-xs text-muted-foreground">
                    {l}
                  </p>
                ))}
              </div>
            ))}
          </div>
          <h2 className="mt-14 text-2xl font-bold">Follow Worldison</h2>
          <p className="mt-2 text-muted-foreground">
            Stay connected with us on social media for updates, safety tips, and company news.
          </p>
          <div className="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {SOCIALS.filter((s) => s.name !== "WhatsApp").map((s) => (
              <a
                key={s.name}
                href={s.href}
                target="_blank"
                rel="noreferrer"
                className="flex items-center gap-4 rounded-xl border border-border bg-card p-4 shadow-xs hover:border-accent/50"
              >
                <span className="flex size-10 items-center justify-center rounded-lg bg-accent-soft text-accent">
                  <SocialIcon name={s.name} className="size-5" />
                </span>
                <span>
                  <span className="block text-sm font-semibold">{s.name}</span>
                  <span className="text-xs text-muted-foreground">{s.handle}</span>
                </span>
              </a>
            ))}
          </div>
          <div className="mt-14 flex flex-col gap-6 rounded-2xl bg-brand-dark p-8 text-brand-dark-foreground md:flex-row md:items-center md:justify-between">
            <div className="max-w-xl">
              <h2 className="flex items-center gap-4 text-2xl font-bold">
                <span className="flex size-12 items-center justify-center rounded-lg bg-brand-dark-foreground/10">
                  <Bot className="size-6 text-accent" />
                </span>
                Chat with our AI Assistant
              </h2>
              <p className="mt-3 text-brand-dark-foreground/75">
                Get instant answers about our services and training courses. Connect with our
                support assistant on WhatsApp or Telegram — available whenever you need help.
              </p>
            </div>
            <div className="flex gap-3">
              <a
                href="https://worldison-nexus-pro.base44.app/api/apps/6a90176403bc551cc777dc36/agents/support_assistant/whatsapp"
                className={`${btn.green} px-5`}
              >
                <MessageCircle className="size-4" />
                WhatsApp
              </a>
              <a
                href="https://worldison-nexus-pro.base44.app/api/apps/6a90176403bc551cc777dc36/agents/support_assistant/telegram"
                className="inline-flex items-center gap-2 rounded-md bg-[oklch(0.6_0.15_240)] px-5 py-2.5 text-sm font-semibold text-accent-foreground"
              >
                <Send className="size-4" />
                Telegram
              </a>
            </div>
          </div>
          <div className="mt-14 grid gap-10 lg:grid-cols-2">
            <form onSubmit={submitContactMessage}>
              <h2 className="text-2xl font-bold">Send us a message</h2>
              <p className="mt-2 text-muted-foreground">
                Fill out the form and our team will get back to you within one business day.
              </p>
              <div className="mt-6 grid gap-4 sm:grid-cols-2">
                <Field label="Full Name *">
                  <input name="name" autoComplete="name" required className={inputCls} />
                </Field>
                <Field label="Email *">
                  <input
                    name="email"
                    type="email"
                    autoComplete="email"
                    required
                    className={inputCls}
                  />
                </Field>
                <Field label="Phone">
                  <input name="phone" type="tel" autoComplete="tel" className={inputCls} />
                </Field>
                <Field label="Subject">
                  <input name="subject" required className={inputCls} />
                </Field>
              </div>
              <div className="mt-4">
                <Field label="Message *">
                  <textarea
                    name="message"
                    required
                    rows={5}
                    className={`${inputCls} h-auto py-2`}
                  />
                </Field>
              </div>
              <button type="submit" className={`${btn.green} mt-5 px-5`}>
                Send Message <Send className="size-4" />
              </button>
            </form>
            <div>
              <h2 className="text-2xl font-bold">Looking for something specific?</h2>
              <div className="mt-6 space-y-3">
                {specific.map(([t, d, to]) => (
                  <Link
                    key={t}
                    to={to}
                    className="block rounded-xl border border-border bg-card p-5 shadow-xs hover:border-accent/50"
                  >
                    <p className="font-semibold">{t}</p>
                    <p className="mt-1 text-sm text-muted-foreground">{d}</p>
                  </Link>
                ))}
              </div>
            </div>
          </div>
        </Container>
      </section>
    </>
  );
}
