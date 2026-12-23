import { Link } from "@tanstack/react-router";
import { useState } from "react";
import { Menu, X } from "lucide-react";
import { LOGO_URL, NAV } from "@/lib/site";

export function Logo({ size = 56 }: { size?: number }) {
  return (
    <img src={LOGO_URL} alt="Worldison Ecosystem" width={size} height={size} className="shrink-0 rounded-full object-cover" style={{ width: size, height: size }} />
  );
}

export function SiteHeader() {
  const [open, setOpen] = useState(false);
  return (
    <header className="sticky top-0 z-50 border-b border-border/60 bg-background/80 backdrop-blur-md">
      <div className="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <Link to="/" aria-label="WorldisonEcosystem" className="flex items-center gap-2">
          <Logo />
          <span className="sr-only">WorldisonEcosystem</span>
        </Link>
        <nav className="hidden items-center gap-1 lg:flex">
          {NAV.map((n) => (
            <Link key={n.to} to={n.to} activeOptions={{ exact: n.to === "/" }}
              className="rounded-md px-3 py-1.5 text-[15px] text-muted-foreground transition-colors hover:text-foreground"
              activeProps={{ className: "bg-card font-medium text-foreground shadow-xs" }}>
              {n.label}
            </Link>
          ))}
        </nav>
        <div className="hidden items-center gap-5 lg:flex">
          <Link to="/verify-certificate" className="text-[15px] font-medium text-foreground hover:text-accent">Verify Certificate</Link>
          <Link to="/login" className="text-[15px] font-medium text-foreground hover:text-accent">Log in</Link>
          <Link to="/register" className="text-[15px] font-medium text-foreground hover:text-accent">Register</Link>
          <Link to="/register" className="rounded-md bg-primary px-3 py-2 text-[13px] font-semibold text-primary-foreground shadow-sm">Get Started</Link>
          <Link to="/request-service" search={{}} className="rounded-md bg-accent px-3 py-2 text-[13px] font-semibold text-accent-foreground shadow-sm hover:bg-accent/90">Request a Service</Link>
        </div>
        <button className="rounded-md p-2 lg:hidden" aria-label="Toggle menu" onClick={() => setOpen((o) => !o)}>
          {open ? <X className="size-6" /> : <Menu className="size-6" />}
        </button>
      </div>
      {open && (
        <div className="border-t border-border bg-background px-4 pb-4 lg:hidden">
          <nav className="flex flex-col py-2">
            {NAV.map((n) => (
              <Link key={n.to} to={n.to} onClick={() => setOpen(false)} activeOptions={{ exact: n.to === "/" }}
                className="rounded-md px-3 py-2.5 text-muted-foreground" activeProps={{ className: "bg-muted font-medium text-foreground" }}>
                {n.label}
              </Link>
            ))}
          </nav>
          <div className="flex flex-col gap-2 border-t border-border pt-3">
            <Link to="/verify-certificate" onClick={() => setOpen(false)} className="rounded-md border border-border px-3 py-2.5 text-center font-medium">Verify Certificate</Link>
            <Link to="/login" onClick={() => setOpen(false)} className="rounded-md border border-border px-3 py-2.5 text-center font-medium">Log in</Link>
            <Link to="/register" onClick={() => setOpen(false)} className="rounded-md border border-border px-3 py-2.5 text-center font-medium">Register</Link>
            <Link to="/register" onClick={() => setOpen(false)} className="rounded-md bg-primary px-3 py-2.5 text-center font-semibold text-primary-foreground">Get Started</Link>
            <Link to="/request-service" search={{}} onClick={() => setOpen(false)} className="rounded-md bg-accent px-3 py-2.5 text-center font-semibold text-accent-foreground">Request a Service</Link>
          </div>
        </div>
      )}
    </header>
  );
}
