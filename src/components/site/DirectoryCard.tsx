import { Link } from "@tanstack/react-router";
import type { LucideIcon } from "lucide-react";
import { IconTile, LinkArrow } from "./ui";

export function DirectoryCard({ to, slug, icon, title, text, cta }: { to: "/industries/$slug" | "/locations/$slug"; slug: string; icon: LucideIcon; title: string; text: string; cta: string }) {
  return (
    <Link to={to} params={{ slug }} className="flex flex-col rounded-xl border border-border bg-card p-6 shadow-xs transition-shadow hover:shadow-md">
      <IconTile icon={icon} />
      <h3 className="mt-5 font-bold text-foreground">{title}</h3>
      <p className="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-muted-foreground">{text}</p>
      <LinkArrow className="mt-4 text-xs">{cta}</LinkArrow>
    </Link>
  );
}
