import { Link } from "@tanstack/react-router";
import { ArrowRight, Mail, Phone } from "lucide-react";
import { EMAIL, PHONE, PHONE_HREF } from "@/lib/site";
import { btn } from "./ui";

/** Sticky sidebar box on service, industry and location detail pages. */
export function RequestBox({ heading, text, href, contact = "phone" }: { heading: string; text: string; href: string; contact?: "phone" | "button" }) {
  return (
    <aside className="h-fit rounded-xl border border-border bg-card p-6 shadow-xs lg:sticky lg:top-28">
      <h3 className="font-bold text-foreground">{heading}</h3>
      <p className="mt-2 text-sm text-muted-foreground">{text}</p>
      <a href={href} className={`${btn.green} mt-5 w-full`}>Request a Quote <ArrowRight className="size-4" /></a>
      {contact === "phone" ? (
        <div className="mt-5 space-y-3 border-t border-border pt-5 text-sm text-muted-foreground">
          <a href={PHONE_HREF} className="flex items-center gap-3 hover:text-foreground"><Phone className="size-4 text-accent" />{PHONE}</a>
          <a href={`mailto:${EMAIL}`} className="flex items-center gap-3 hover:text-foreground"><Mail className="size-4 text-accent" />{EMAIL}</a>
        </div>
      ) : (
        <Link to="/contact" className={`${btn.outline} mt-3 w-full`}>Contact Us</Link>
      )}
    </aside>
  );
}
