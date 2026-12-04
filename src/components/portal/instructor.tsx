import { useState } from "react";
import { BookOpen, DollarSign, Star, Users, X } from "lucide-react";
import { Badge, Panel, Progress, StatCard, Table, statusTone, td } from "./widgets";
import { instructorCourses, roster, submissions } from "@/lib/portal-mock";
import { btn } from "@/components/site/ui";
import { cn } from "@/lib/utils";

export function InstructorOverview() {
  return (
    <div className="space-y-6">
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard icon={Users} label="Active students" value="135" note="+12 this month" />
        <StatCard icon={BookOpen} label="Courses" value="4" note="3 active, 1 draft" />
        <StatCard icon={Star} label="Average rating" value="4.8" />
        <StatCard icon={DollarSign} label="Earnings (Dec)" value="₦1,240,000" />
      </div>
      <div className="grid gap-6 xl:grid-cols-2"><InstructorCourses compact /><Panel title="Pending grading"><SubList onlyPending /></Panel></div>
    </div>
  );
}

export function InstructorCourses({ compact = false }: { compact?: boolean }) {
  return (
    <Panel title="My courses" action={!compact && <button className={cn(btn.green, "px-4 py-2")}>New course</button>}>
      <ul className="space-y-4">{instructorCourses.map((c) => (
        <li key={c.title} className="rounded-lg border border-border p-4">
          <div className="flex flex-wrap items-center justify-between gap-2"><p className="font-semibold text-foreground">{c.title}</p><Badge tone={statusTone(c.status)}>{c.status}</Badge></div>
          <p className="mt-1 text-xs text-muted-foreground">{c.students} students · {c.rating ? `★ ${c.rating}` : "No ratings yet"}</p>
          <div className="mt-3 flex items-center gap-3"><Progress value={c.completion} /><span className="text-xs font-semibold">{c.completion}%</span></div>
          {!compact && <div className="mt-3 flex gap-3 text-sm font-semibold"><button className="text-accent">Edit content</button><button className="text-muted-foreground hover:text-foreground">View roster</button></div>}
        </li>))}</ul>
    </Panel>
  );
}

export function InstructorStudents() {
  const [q, setQ] = useState("");
  const rows = roster.filter((r) => r.name.toLowerCase().includes(q.toLowerCase()));
  return (
    <Panel title="Students" action={<input value={q} onChange={(e) => setQ(e.target.value)} placeholder="Search students…" className="w-48 rounded-md border border-border bg-background px-3 py-1.5 text-sm" />}>
      <Table head={["Student", "Course", "Progress", "Last active"]}>{rows.map((r) => (
        <tr key={r.name}><td className={cn(td, "font-medium text-foreground")}>{r.name}</td><td className={td}>{r.course}</td>
          <td className={td}><div className="flex w-40 items-center gap-2"><Progress value={r.progress} /><span className="text-xs">{r.progress}%</span></div></td><td className={cn(td, "text-muted-foreground")}>{r.last}</td></tr>))}</Table>
    </Panel>
  );
}

function SubList({ onlyPending = false }: { onlyPending?: boolean }) {
  const [open, setOpen] = useState<(typeof submissions)[number] | null>(null);
  const rows = onlyPending ? submissions.filter((s) => s.status === "Pending") : submissions;
  return (
    <>
      <Table head={["Student", "Submission", "Submitted", "Status", ""]}>{rows.map((s) => (
        <tr key={s.item + s.student}><td className={cn(td, "font-medium text-foreground")}>{s.student}</td><td className={td}>{s.item}<p className="text-xs text-muted-foreground">{s.course}</p></td>
          <td className={cn(td, "text-muted-foreground")}>{s.submitted}</td><td className={td}><Badge tone={statusTone(s.status)}>{s.status}</Badge></td>
          <td className={td}><button onClick={() => setOpen(s)} className="text-sm font-semibold text-accent">{s.status === "Pending" ? "Grade" : "View"}</button></td></tr>))}</Table>
      {open && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" onClick={() => setOpen(null)}>
          <div className="w-full max-w-lg rounded-xl bg-card p-6 shadow-xl" onClick={(e) => e.stopPropagation()}>
            <div className="flex items-start justify-between"><div><h3 className="text-lg font-bold text-foreground">{open.item}</h3><p className="text-sm text-muted-foreground">{open.student} · {open.course}</p></div><button aria-label="Close" onClick={() => setOpen(null)}><X className="size-5" /></button></div>
            <div className="mt-4 rounded-lg bg-muted p-4 text-sm text-muted-foreground">Submitted answer / attached file preview appears here.</div>
            <label className="mt-4 block text-sm font-semibold text-foreground">Score (out of 100)<input type="number" defaultValue={open.status === "Graded" ? 78 : undefined} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" /></label>
            <label className="mt-3 block text-sm font-semibold text-foreground">Feedback<textarea rows={3} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" /></label>
            <div className="mt-5 flex justify-end gap-2"><button onClick={() => setOpen(null)} className={btn.outline}>Cancel</button><button onClick={() => setOpen(null)} className={btn.green}>Save grade</button></div>
          </div>
        </div>)}
    </>
  );
}
export function InstructorGrading() { return <Panel title="Submissions"><SubList /></Panel>; }
