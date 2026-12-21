import { createFileRoute } from "@tanstack/react-router";
import { Award, QrCode, Search, ShieldCheck } from "lucide-react";
import { inputCls } from "@/components/site/Field";
import { Container, IconTile, PageHero, Pill, btn } from "@/components/site/ui";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/verify-certificate")({
  head: () =>
    pageHead(
      "Verify a Worldison Certificate",
      "Enter the certificate number to verify its authenticity and status.",
    ),
  component: () => (
    <>
      <PageHero
        center
        badge={
          <Pill icon={QrCode} dark>
            Certificate Verification
          </Pill>
        }
        title="Verify a Worldison Certificate"
        subtitle="Enter the certificate number to verify its authenticity and status. All Worldison Academy certificates are digitally verifiable."
      />
      <Container className="max-w-2xl py-16">
        <form
          action="/verify.php"
          method="get"
          className="rounded-xl border border-border bg-card p-8 shadow-xs"
        >
          <label className="font-semibold" htmlFor="cert">
            Certificate Number
          </label>
          <div className="mt-3 flex gap-2">
            <input
              id="cert"
              name="code"
              required
              placeholder="e.g. WLD-AC-2026-0001"
              className={inputCls}
            />
            <button className={`${btn.green} px-5`}>
              Verify <Search className="size-4" />
            </button>
          </div>
          <p className="mt-3 text-xs text-muted-foreground">
            The certificate number can be found on your digital certificate or below the QR code.
          </p>
        </form>
      </Container>
      <section className="bg-muted/60 py-16">
        <Container className="grid max-w-4xl gap-6 sm:grid-cols-3">
          {[
            [
              ShieldCheck,
              "Authentic",
              "Every certificate is digitally signed and uniquely numbered.",
            ],
            [
              QrCode,
              "QR Verifiable",
              "Scan the QR code on any certificate to verify it instantly.",
            ],
            [Award, "Recognised", "Worldison certificates are recognised across industries."],
          ].map(([I, t, d]) => (
            <div
              key={t as string}
              className="flex flex-col items-center rounded-xl border border-border bg-card p-6 text-center shadow-xs"
            >
              <IconTile icon={I as typeof Award} className="size-12" />
              <h3 className="mt-4 font-bold">{t as string}</h3>
              <p className="mt-1 text-xs text-muted-foreground">{d as string}</p>
            </div>
          ))}
        </Container>
      </section>
    </>
  ),
});
