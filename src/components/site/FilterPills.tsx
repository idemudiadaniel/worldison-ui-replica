import { cn } from "@/lib/utils";

export function FilterPills({ options, value, onChange, tone = "dark", size = "md" }: {
  options: string[]; value: string; onChange: (v: string) => void; tone?: "dark" | "green"; size?: "md" | "sm";
}) {
  return (
    <div className="flex flex-wrap gap-2">
      {options.map((o) => (
        <button key={o} type="button" onClick={() => onChange(o)}
          className={cn("rounded-full font-medium transition-colors", size === "md" ? "px-4 py-1.5 text-sm" : "px-3 py-1 text-xs",
            value === o ? (tone === "dark" ? "bg-primary text-primary-foreground" : "bg-accent text-accent-foreground") : "bg-muted text-muted-foreground hover:text-foreground")}>
          {o}
        </button>
      ))}
    </div>
  );
}
