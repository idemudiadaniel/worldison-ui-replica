import { Link } from "@tanstack/react-router";
import { ArrowRight, Clock, Users } from "lucide-react";
import type { Course, Service } from "@/lib/content";
import { serviceIcons } from "./icons";
import { LinkArrow } from "./ui";

/** "Integrated services" card with photo fading into white, used on Home and Services. */
export function ServiceCard({ s }: { s: Service }) {
  const Icon = serviceIcons[s.slug] ?? serviceIcons["hse-safety"]!;
  return (
    <Link to="/services/$slug" params={{ slug: s.slug }}
      className="group flex flex-col overflow-hidden rounded-xl border border-border bg-card shadow-xs transition-shadow hover:shadow-md">
      <div className="relative h-44 overflow-hidden">
        <img src={s.image} alt={s.title} loading="lazy" className="size-full object-cover transition-transform duration-500 group-hover:scale-105" />
        <div className="absolute inset-0 bg-linear-to-b from-transparent via-transparent to-card" />
        <div className="absolute top-3 left-3 flex size-9 items-center justify-center rounded-lg bg-card/90 text-accent shadow-xs"><Icon className="size-4" /></div>
      </div>
      <div className="flex flex-1 flex-col p-6 pt-4">
        <h3 className="font-bold text-foreground">{s.title}</h3>
        <p className="mt-2 flex-1 text-sm leading-relaxed text-muted-foreground">{s.subtitle}</p>
        <LinkArrow className="mt-4">Learn more</LinkArrow>
      </div>
    </Link>
  );
}

export function CourseCard({ c, clamp = false }: { c: Course; clamp?: boolean }) {
  return (
    <Link to="/academy/$slug" params={{ slug: c.slug }}
      className="group flex flex-col overflow-hidden rounded-xl border border-border bg-card shadow-xs transition-shadow hover:shadow-md">
      <div className="relative aspect-[16/10] overflow-hidden">
        <img src={c.image} alt={c.title} loading="lazy" className="size-full object-cover transition-transform duration-500 group-hover:scale-105" />
        <span className="absolute top-3 left-3 rounded-md bg-accent px-2 py-0.5 text-xs font-semibold text-accent-foreground">{c.category}</span>
        <span className="absolute top-3 right-3 rounded-md bg-card px-2 py-0.5 text-xs font-semibold text-foreground">{c.level}</span>
      </div>
      <div className="flex flex-1 flex-col p-5">
        <h3 className="font-bold leading-snug text-foreground">{c.title}</h3>
        <p className={`mt-2 flex-1 text-sm text-muted-foreground ${clamp ? "line-clamp-2" : ""}`}>{c.subtitle}</p>
        <div className="mt-4 flex items-center gap-4 text-xs text-muted-foreground">
          <span className="flex items-center gap-1.5"><Clock className="size-3.5" />{c.duration}</span>
          <span className="flex items-center gap-1.5"><Users className="size-3.5" />{c.seats} seats</span>
        </div>
        <div className="mt-4 flex items-end justify-between border-t border-border pt-4">
          <div>
            <p className="text-xs text-muted-foreground">Course fee</p>
            <p className="font-heading text-lg font-bold text-foreground">{c.fee}</p>
          </div>
          <span className="inline-flex items-center gap-1 text-sm font-semibold text-accent">View <ArrowRight className="size-4" /></span>
        </div>
      </div>
    </Link>
  );
}
