import type { ReactNode } from "react";
import type { LucideIcon } from "lucide-react";
import { cn } from "@/lib/utils";

export function StatCard({ icon: Icon, label, value, note }: { icon: LucideIcon; label: string; value: string; note?: string }) {
  return (
    <div className="rounded-xl border border-border bg-card p-5 shadow-xs">
      <div className="flex items-center justify-between gap-3">
        <p className="text-sm text-muted-foreground">{label}</p>
        <div className="flex size-9 items-center justify-center rounded-lg bg-accent-soft text-accent"><Icon className="size-4" /></div>
      </div>
      <p className="mt-3 text-2xl font-bold text-foreground">{value}</p>
      {note && <p className="mt-1 text-xs text-muted-foreground">{note}</p>}
    </div>
  );
}

export function Panel({ title, action, children, className }: { title?: ReactNode; action?: ReactNode; children: ReactNode; className?: string }) {
  return (
    <section className={cn("rounded-xl border border-border bg-card shadow-xs", className)}>
      {title && (
        <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
          <h2 className="font-bold text-foreground">{title}</h2>{action}
        </div>
      )}
      <div className="p-5">{children}</div>
    </section>
  );
}

export function Progress({ value }: { value: number }) {
  return <div className="h-2 w-full overflow-hidden rounded-full bg-muted"><div className="h-full rounded-full bg-accent" style={{ width: `${value}%` }} /></div>;
}

const tones: Record<string, string> = {
  green: "bg-accent-soft text-accent", gray: "bg-muted text-muted-foreground",
  amber: "bg-amber-100 text-amber-800", red: "bg-red-100 text-red-700", blue: "bg-blue-100 text-blue-700",
};
export function Badge({ tone = "gray", children }: { tone?: keyof typeof tones | string; children: ReactNode }) {
  return <span className={cn("inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold", tones[tone] ?? tones["gray"])}>{children}</span>;
}

export function statusTone(s: string) {
  if (["Fulfilled", "Graded", "Active", "Completed", "Distinction"].includes(s)) return "green";
  if (["In Progress", "Pending", "Draft", "Merit"].includes(s)) return "amber";
  if (["New"].includes(s)) return "blue";
  if (["High", "Suspended"].includes(s)) return "red";
  return "gray";
}

export function Table({ head, children }: { head: string[]; children: ReactNode }) {
  return (
    <div className="overflow-x-auto">
      <table className="w-full min-w-[640px] text-left text-sm">
        <thead><tr className="border-b border-border text-xs uppercase tracking-wide text-muted-foreground">{head.map((h) => <th key={h} className="px-3 py-2 font-semibold">{h}</th>)}</tr></thead>
        <tbody className="divide-y divide-border">{children}</tbody>
      </table>
    </div>
  );
}
export const td = "px-3 py-3 align-middle";
