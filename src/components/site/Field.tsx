import type { ReactNode } from "react";

export const inputCls = "h-10 w-full rounded-md border border-input bg-background px-3 text-sm placeholder:text-muted-foreground focus:border-accent focus:outline-hidden focus:ring-2 focus:ring-ring/30";

export function Field({ label, children, extra }: { label: string; children: ReactNode; extra?: ReactNode }) {
  return (
    <label className="block">
      <span className="mb-1.5 flex items-center justify-between text-sm font-medium text-foreground">{label}{extra}</span>
      {children}
    </label>
  );
}
