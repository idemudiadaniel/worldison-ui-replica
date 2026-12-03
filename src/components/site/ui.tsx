// Small reusable building blocks shared by every Worldison page.
import { Link } from "@tanstack/react-router";
import type { ReactNode } from "react";
import type { LucideIcon } from "lucide-react";
import { ArrowRight, CheckCircle2, ChevronRight } from "lucide-react";
import ReactMarkdown from "react-markdown";
import { cn } from "@/lib/utils";

export function Container({ className, children }: { className?: string; children: ReactNode }) {
  return <div className={cn("mx-auto max-w-7xl px-4 sm:px-6 lg:px-8", className)}>{children}</div>;
}

/** Green pill label with a dot, used above section headings ("WHAT WE DO"). */
export function Eyebrow({ children, dark = false }: { children: ReactNode; dark?: boolean }) {
  return (
    <span className={cn("inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold tracking-wider uppercase",
      dark ? "bg-accent/15 text-accent" : "bg-accent-soft text-accent")}>
      <span className="size-1.5 rounded-full bg-accent" />{children}
    </span>
  );
}

/** Bordered pill with an icon ("Worldison Academy", "Training Methodology"). */
export function Pill({ icon: Icon, children, dark = false }: { icon?: LucideIcon; children: ReactNode; dark?: boolean }) {
  return (
    <span className={cn("inline-flex items-center gap-1.5 rounded-md border px-2.5 py-0.5 text-xs font-medium",
      dark ? "border-accent/30 bg-accent/15 text-accent" : "border-accent/30 bg-accent-soft text-accent")}>
      {Icon && <Icon className="size-3.5" />}{children}
    </span>
  );
}

export function SectionHeading({ eyebrow, title, text, center = true }: { eyebrow?: ReactNode; title: ReactNode; text?: ReactNode; center?: boolean }) {
  return (
    <div className={cn("max-w-2xl", center && "mx-auto text-center")}>
      {eyebrow}
      <h2 className="mt-4 text-3xl font-bold text-foreground sm:text-4xl">{title}</h2>
      {text && <p className="mt-4 text-lg text-muted-foreground">{text}</p>}
    </div>
  );
}

export type Crumb = { label: string; to?: string };

export function Breadcrumbs({ items, sep = "/" }: { items: Crumb[]; sep?: "/" | ">" }) {
  return (
    <nav aria-label="Breadcrumb" className="flex flex-wrap items-center gap-2 text-sm text-brand-dark-foreground/80">
      {items.map((c, i) => (
        <span key={i} className="flex items-center gap-2">
          {i > 0 && (sep === ">" ? <ChevronRight className="size-3.5" /> : <span>/</span>)}
          {c.to ? <Link to={c.to} className="hover:text-brand-dark-foreground">{c.label}</Link> : <span className="text-accent">{c.label}</span>}
        </span>
      ))}
    </nav>
  );
}

/** Dark grid hero used at the top of every inner page. */
export function PageHero({ crumbs, badge, icon: Icon, title, subtitle, center = false, children, aside }: {
  crumbs?: Crumb[]; badge?: ReactNode; icon?: LucideIcon; title: ReactNode; subtitle?: ReactNode; center?: boolean; children?: ReactNode; aside?: ReactNode;
}) {
  return (
    <section className="hero-grid text-brand-dark-foreground">
      <Container className={cn("py-16 sm:py-20", aside && "grid items-center gap-10 lg:grid-cols-2")}>
        <div className={cn(center && "mx-auto max-w-3xl text-center")}>
          {crumbs && <div className="mb-6"><Breadcrumbs items={crumbs} /></div>}
          <div className={cn(Icon && "flex gap-5")}>
            {Icon && <div className="flex size-16 shrink-0 items-center justify-center rounded-xl bg-accent text-accent-foreground"><Icon className="size-8" /></div>}
            <div>
              {badge && <div className="mb-3">{badge}</div>}
              <h1 className={cn("text-4xl font-extrabold tracking-tight sm:text-5xl", !center && "max-w-3xl")}>{title}</h1>
              {subtitle && <p className={cn("mt-4 text-lg text-brand-dark-foreground/80", center ? "mx-auto max-w-2xl" : "max-w-2xl")}>{subtitle}</p>}
              {children}
            </div>
          </div>
        </div>
        {aside}
      </Container>
    </section>
  );
}

export function IconTile({ icon: Icon, solid = false, className }: { icon: LucideIcon; solid?: boolean; className?: string }) {
  return (
    <div className={cn("flex size-10 items-center justify-center rounded-lg", solid ? "bg-accent text-accent-foreground" : "bg-accent-soft text-accent", className)}>
      <Icon className="size-5" />
    </div>
  );
}

export function FeatureCard({ icon, title, text }: { icon: LucideIcon; title: string; text: string }) {
  return (
    <div className="rounded-xl border border-border bg-card p-6 shadow-xs">
      <IconTile icon={icon} />
      <h3 className="mt-5 font-bold text-foreground">{title}</h3>
      <p className="mt-2 text-sm leading-relaxed text-muted-foreground">{text}</p>
    </div>
  );
}

export function CheckItem({ children }: { children: ReactNode }) {
  return (
    <div className="flex items-center gap-3 rounded-lg border border-border bg-muted/50 px-4 py-3 text-sm font-medium text-foreground">
      <CheckCircle2 className="size-5 shrink-0 text-accent" />{children}
    </div>
  );
}

export function LinkArrow({ children, className }: { children: ReactNode; className?: string }) {
  return <span className={cn("inline-flex items-center gap-1.5 text-sm font-semibold text-accent", className)}>{children}<ArrowRight className="size-4" /></span>;
}

export const btn = {
  green: "inline-flex items-center justify-center gap-2 rounded-md bg-accent px-6 py-2.5 text-sm font-semibold text-accent-foreground shadow-sm transition-colors hover:bg-accent/90",
  dark: "inline-flex items-center justify-center gap-2 rounded-md bg-primary px-6 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90",
  outline: "inline-flex items-center justify-center gap-2 rounded-md border border-border bg-card px-6 py-2.5 text-sm font-semibold text-foreground shadow-xs hover:bg-muted",
  ghostDark: "inline-flex items-center justify-center gap-2 rounded-md border border-brand-dark-border bg-brand-dark-foreground/5 px-6 py-2.5 text-sm font-semibold text-brand-dark-foreground hover:bg-brand-dark-foreground/10",
};

/** Renders original rich text, keeping the original wording and escapes. */
export function Prose({ children, className }: { children: string; className?: string }) {
  return (
    <div className={cn(
      "space-y-4 text-muted-foreground leading-relaxed [&_a]:text-accent [&_h2]:mt-8 [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-foreground [&_h3]:mt-6 [&_h3]:font-bold [&_h3]:text-foreground [&_h4]:font-semibold [&_h4]:text-foreground [&_img]:rounded-lg [&_li]:relative [&_li]:pl-5 [&_li]:before:absolute [&_li]:before:left-0 [&_li]:before:top-2.5 [&_li]:before:size-1.5 [&_li]:before:rounded-full [&_li]:before:bg-accent [&_ol>li]:before:hidden [&_ol]:list-decimal [&_ol]:pl-5 [&_strong]:text-foreground [&_ul]:space-y-2",
      className)}>
      <ReactMarkdown>{children}</ReactMarkdown>
    </div>
  );
}
