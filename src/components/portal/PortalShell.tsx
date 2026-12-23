import { Link, useNavigate } from "@tanstack/react-router";
import { useState, type ReactNode } from "react";
import type { LucideIcon } from "lucide-react";
import { Bell, Eye, LogOut, Menu, X } from "lucide-react";
import { Logo } from "@/components/site/SiteHeader";
import { cn } from "@/lib/utils";
import { useAuth } from "@/lib/portal/auth-context";

export type PortalTab = { id: string; label: string; icon: LucideIcon };

const PORTALS = [
  { to: "/student", label: "Student" },
  { to: "/instructor", label: "Instructor" },
  { to: "/staff", label: "Staff" },
  { to: "/admin", label: "Admin" },
  { to: "/", label: "Public site" },
] as const;

/** Layout for every signed-in portal: preview switcher bar, sidebar, top bar. */
export function PortalShell({ portal, user, tabs, tab, onTab, children }: {
  portal: string; user: { name: string; role: string }; tabs: PortalTab[]; tab?: string; onTab: (id: string) => void; children: ReactNode;
}) {
  const [open, setOpen] = useState(false);
  const navigate = useNavigate();
  const auth = useAuth();
  const current = (tabs.find((t) => t.id === tab) ?? tabs[0])!;
  const nav = (
    <nav className="flex flex-col gap-1 p-3">
      {tabs.map((t) => (
        <button key={t.id} type="button" onClick={() => { onTab(t.id); setOpen(false); }}
          className={cn("flex items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm transition-colors",
            t.id === current.id ? "bg-accent text-accent-foreground font-semibold" : "text-brand-dark-foreground/75 hover:bg-brand-dark-foreground/10 hover:text-brand-dark-foreground")}>
          <t.icon className="size-4 shrink-0" />{t.label}
        </button>
      ))}
    </nav>
  );
  return (
    <div className="min-h-screen bg-muted/40">
      <div className="flex flex-wrap items-center gap-2 bg-accent px-4 py-2 text-xs font-medium text-accent-foreground">
        <Eye className="size-3.5" /><span>Authentication live; admin user management live; other portal data remains mock.</span>
        <span className="ml-auto flex flex-wrap gap-1">
          {PORTALS.map((p) => (
            <Link key={p.to} to={p.to} activeOptions={{ exact: true }} className="rounded px-2 py-0.5 hover:bg-white/15" activeProps={{ className: "bg-white/25 font-semibold" }}>{p.label}</Link>
          ))}
        </span>
      </div>
      <div className="flex">
        <aside className="sticky top-0 hidden h-screen w-64 shrink-0 flex-col bg-brand-dark text-brand-dark-foreground lg:flex">
          <div className="flex items-center gap-3 border-b border-brand-dark-border px-4 py-4"><Logo size={40} /><div><p className="font-bold">Worldison</p><p className="text-xs text-brand-dark-foreground/60">{portal}</p></div></div>
          {nav}
          <button type="button" onClick={async () => { await auth.logout(); await navigate({ to: "/login" }); }} className="mt-auto flex items-center gap-3 border-t border-brand-dark-border px-6 py-4 text-sm text-brand-dark-foreground/75 hover:text-brand-dark-foreground"><LogOut className="size-4" />Log out</button>
        </aside>
        {open && (
          <div className="fixed inset-0 z-50 lg:hidden">
            <div className="absolute inset-0 bg-black/50" onClick={() => setOpen(false)} />
            <aside className="relative h-full w-64 bg-brand-dark text-brand-dark-foreground">
              <div className="flex items-center justify-between border-b border-brand-dark-border px-4 py-4"><Logo size={36} /><button aria-label="Close menu" onClick={() => setOpen(false)}><X className="size-5" /></button></div>
              {nav}
            </aside>
          </div>
        )}
        <div className="min-w-0 flex-1">
          <header className="sticky top-0 z-40 flex h-16 items-center gap-3 border-b border-border bg-background/90 px-4 backdrop-blur-md sm:px-6">
            <button className="rounded-md p-2 lg:hidden" aria-label="Open menu" onClick={() => setOpen(true)}><Menu className="size-5" /></button>
            <h1 className="min-w-0 truncate text-lg font-bold text-foreground">{current.label}</h1>
            <div className="ml-auto flex items-center gap-3">
              <button className="relative rounded-full p-2 text-muted-foreground hover:bg-muted" aria-label="Notifications"><Bell className="size-5" /><span className="absolute right-1.5 top-1.5 size-2 rounded-full bg-accent" /></button>
              <div className="flex size-9 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground">{user.name.split(" ").map((w) => w[0]).slice(0, 2).join("")}</div>
              <div className="hidden sm:block"><p className="text-sm font-semibold leading-tight text-foreground">{user.name}</p><p className="text-xs text-muted-foreground">{user.role}</p></div>
            </div>
          </header>
          <main className="p-4 sm:p-6 lg:p-8">{children}</main>
        </div>
      </div>
    </div>
  );
}

export function parseTab(search: Record<string, unknown>): { tab?: string } {
  return { tab: typeof search["tab"] === "string" ? (search["tab"] as string) : undefined };
}
