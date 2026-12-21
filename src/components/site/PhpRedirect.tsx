import { useEffect } from "react";

export function PhpRedirect({ href, label }: { href: string; label: string }) {
  useEffect(() => {
    window.location.replace(href);
  }, [href]);

  return (
    <main className="flex min-h-screen items-center justify-center bg-background px-4 text-center">
      <p className="text-muted-foreground">
        Redirecting to {label}…{" "}
        <a className="font-medium text-foreground underline" href={href}>
          Continue
        </a>
      </p>
    </main>
  );
}
