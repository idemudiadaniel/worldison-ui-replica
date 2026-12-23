import { Link } from "@tanstack/react-router";
import { ArrowRight, LogIn, Mail, MapPin, Phone } from "lucide-react";
import { Logo } from "./SiteHeader";
import { SocialIcon } from "./SocialIcon";
import { EMAIL, PHONE, PHONE_HREF, SOCIALS } from "@/lib/site";

const footerServices = ["HSE & Safety Services", "Environmental Services", "Cleaning Services", "Fumigation & Pest Control", "Security Services", "Training & Consultancy", "Equipment & PPE Supply"];
const quickLinks = [
  ["About Us", "/about"], ["All Services", "/services"], ["Locations We Serve", "/locations"], ["Industries We Serve", "/industries"],
  ["Projects", "/projects"], ["Knowledge Centre", "/knowledge-centre"], ["Worldison Academy", "/academy"], ["Verify Certificate", "/verify-certificate"],
  ["Request a Service", "/request-service"], ["Contact Us", "/contact"], ["Service Assistant", "/assistant"],
] as const;
const portals = [["Student Portal", "/student"], ["Instructor Portal", "/instructor"], ["Admin Dashboard", "/admin"], ["Dashboard", "/student"], ["Login", "/login"], ["Register", "/register"]] as const;

export function SiteFooter() {
  return (
    <footer className="bg-brand-dark text-brand-dark-foreground">
      <div className="mx-auto max-w-7xl px-4 pt-16 pb-8 sm:px-6 lg:px-8">
        <div className="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
          <div>
            <Link to="/" className="flex items-center gap-3">
              <Logo size={48} />
              <span className="text-[11px] font-medium tracking-[0.15em] text-brand-dark-muted uppercase"><span className="sr-only">WorldisonEcosystem </span>Integrated Services</span>
            </Link>
            <p className="mt-6 text-sm leading-relaxed text-brand-dark-foreground/80">
              A technology-driven organisation delivering integrated HSE, environmental, security, training and consultancy services across industries.
            </p>
            <div className="mt-6 flex flex-wrap gap-2">
              {SOCIALS.map((s) => (
                <a key={s.name} href={s.href} target="_blank" rel="noreferrer" title={s.name} aria-label={s.name}
                  className="flex size-8 items-center justify-center rounded-full border border-brand-dark-border bg-brand-dark-foreground/5 text-brand-dark-foreground/80 hover:text-accent">
                  <SocialIcon name={s.name} className="size-3.5" />
                </a>
              ))}
            </div>
          </div>
          <div>
            <h4 className="text-sm font-semibold tracking-wider text-accent uppercase">Services</h4>
            <ul className="mt-5 space-y-3.5">
              {footerServices.map((s) => (
                <li key={s}><Link to="/services" className="text-sm text-brand-dark-foreground/80 hover:text-accent">{s}</Link></li>
              ))}
            </ul>
          </div>
          <div>
            <h4 className="text-sm font-semibold tracking-wider text-accent uppercase">Quick Links</h4>
            <ul className="mt-5 space-y-2.5">
              {quickLinks.map(([l, to]) => (
                <li key={l}><Link to={to} className="text-sm text-brand-dark-foreground/80 hover:text-accent">{l}</Link></li>
              ))}
            </ul>
          </div>
          <div>
            <h4 className="text-sm font-semibold tracking-wider text-accent uppercase">Get in Touch</h4>
            <ul className="mt-5 space-y-3 text-sm text-brand-dark-foreground/80">
              <li className="flex gap-3"><MapPin className="mt-0.5 size-4 shrink-0 text-accent" />197 Ugbowo Lagos Road, Opp Union Bank, Benin City</li>
              <li className="flex gap-3"><Phone className="mt-0.5 size-4 shrink-0 text-accent" /><a href={PHONE_HREF}>{PHONE}</a></li>
              <li className="flex gap-3"><Mail className="mt-0.5 size-4 shrink-0 text-accent" /><a href={`mailto:${EMAIL}`}>{EMAIL}</a></li>
            </ul>
            <form className="mt-6 flex gap-2" onSubmit={(e) => e.preventDefault()}>
              <input type="email" placeholder="Email address" aria-label="Email address"
                className="h-9 min-w-0 flex-1 rounded-md border border-brand-dark-border bg-brand-dark-foreground/5 px-3 text-sm placeholder:text-brand-dark-muted focus:outline-hidden focus:ring-2 focus:ring-ring" />
              <button type="submit" aria-label="Subscribe" className="flex size-9 shrink-0 items-center justify-center rounded-md bg-accent text-accent-foreground"><ArrowRight className="size-4" /></button>
            </form>
          </div>
        </div>
        <div className="mt-12 border-t border-brand-dark-border pt-6">
          <div className="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
            <LogIn className="size-4 text-accent" />
            {portals.map(([l, to]) => (<Link key={l} to={to} className="text-brand-dark-foreground/80 hover:text-accent">{l}</Link>))}
          </div>
          <div className="mt-4 flex flex-col gap-3 text-xs text-brand-dark-muted sm:flex-row sm:items-center sm:justify-between">
            <p>© 2026 Worldison Integrated Services. All rights reserved.</p>
            <div className="flex gap-6">
              <Link to="/privacy-policy" className="hover:text-accent">Privacy Policy</Link>
              <Link to="/refund-policy" className="hover:text-accent">Refund Policy</Link>
              <Link to="/terms" className="hover:text-accent">Terms & Conditions</Link>
            </div>
          </div>
        </div>
      </div>
    </footer>
  );
}
