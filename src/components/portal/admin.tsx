import { useState } from "react";
import { Activity, BookOpen, ClipboardList, GraduationCap, Users, X } from "lucide-react";
import { Badge, Panel, StatCard, Table, statusTone, td } from "./widgets";
import { activity, enrolmentTrend, instructorCourses, serviceRequests, users } from "@/lib/portal-mock";
import { FilterPills } from "@/components/site/FilterPills";
import { btn } from "@/components/site/ui";
import { cn } from "@/lib/utils";

const MONTHS = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

export function AdminOverview() {
  const max = Math.max(...enrolmentTrend);
  return (
    <div className="space-y-6">
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard icon={GraduationCap} label="Students" value="1,284" note="+104 this month" />
        <StatCard icon={Users} label="Instructors" value="18" />
        <StatCard icon={ClipboardList} label="Open service requests" value="4" note="2 high urgency" />
        <StatCard icon={BookOpen} label="Certificates issued" value="962" />
      </div>
      <div className="grid gap-6 xl:grid-cols-3">
        <Panel title="Enrolments (2026)" className="xl:col-span-2">
          <div className="flex h-56 items-end gap-2">{enrolmentTrend.map((v, i) => (
            <div key={i} className="flex flex-1 flex-col items-center gap-2"><div className="w-full rounded-t-md bg-accent" style={{ height: `${(v / max) * 100}%` }} title={`${v}`} /><span className="text-[10px] text-muted-foreground">{MONTHS[i]}</span></div>))}</div>
        </Panel>
        <Panel title="Recent activity"><ul className="space-y-3">{activity.map((a) => <li key={a} className="flex gap-3 text-sm"><Activity className="mt-0.5 size-4 shrink-0 text-accent" /><span className="text-muted-foreground">{a}</span></li>)}</ul></Panel>
      </div>
    </div>
  );
}

export function AdminRequests() {
  const [filter, setFilter] = useState("All");
  const [open, setOpen] = useState<(typeof serviceRequests)[number] | null>(null);
  const rows = serviceRequests.filter((r) => filter === "All" || r.status === filter);
  return (
    <>
      <Panel title="Service requests" action={<FilterPills size="sm" options={["All", "New", "In Progress", "Fulfilled"]} value={filter} onChange={setFilter} />}>
        <Table head={["Ref", "Company", "Service", "Location", "Urgency", "Status", "Date", ""]}>{rows.map((r) => (
          <tr key={r.ref}><td className={cn(td, "font-mono text-xs")}>{r.ref}</td><td className={cn(td, "font-medium text-foreground")}>{r.company}</td><td className={td}>{r.service}</td><td className={td}>{r.location}</td>
            <td className={td}><Badge tone={r.urgency === "High" ? "red" : "gray"}>{r.urgency}</Badge></td><td className={td}><Badge tone={statusTone(r.status)}>{r.status}</Badge></td>
            <td className={cn(td, "text-muted-foreground")}>{r.date}</td><td className={td}><button onClick={() => setOpen(r)} className="text-sm font-semibold text-accent">View</button></td></tr>))}</Table>
      </Panel>
      {open && (
        <div className="fixed inset-0 z-50 flex justify-end bg-black/50" onClick={() => setOpen(null)}>
          <aside className="h-full w-full max-w-md overflow-y-auto bg-card p-6 shadow-xl" onClick={(e) => e.stopPropagation()}>
            <div className="flex items-start justify-between"><div><p className="font-mono text-xs text-muted-foreground">{open.ref}</p><h3 className="text-xl font-bold text-foreground">{open.company}</h3></div><button aria-label="Close" onClick={() => setOpen(null)}><X className="size-5" /></button></div>
            <dl className="mt-6 space-y-4 text-sm">{([["Contact", open.contact], ["Service", open.service], ["Location", open.location], ["Urgency", open.urgency], ["Received", open.date], ["Details", open.details]] as const).map(([k, v]) => (
              <div key={k}><dt className="text-xs font-semibold uppercase tracking-wide text-muted-foreground">{k}</dt><dd className="mt-1 text-foreground">{v}</dd></div>))}</dl>
            <label className="mt-6 block text-sm font-semibold text-foreground">Status<select defaultValue={open.status} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2"><option>New</option><option>In Progress</option><option>Fulfilled</option></select></label>
            <label className="mt-3 block text-sm font-semibold text-foreground">Assign to<select className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2"><option>Joy Asemota</option><option>Field Team A</option><option>Field Team B</option></select></label>
            <label className="mt-3 block text-sm font-semibold text-foreground">Internal note<textarea rows={3} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" /></label>
            <button onClick={() => setOpen(null)} className={cn(btn.green, "mt-5 w-full")}>Save changes</button>
          </aside>
        </div>)}
    </>
  );
}

export function AdminUsers() {
  const [role, setRole] = useState("All");
  const rows = users.filter((u) => role === "All" || u.role === role);
  return (
    <Panel title="Users" action={<FilterPills size="sm" options={["All", "Student", "Instructor", "Staff", "Admin"]} value={role} onChange={setRole} />}>
      <Table head={["Name", "Email", "Role", "Status", "Joined", ""]}>{rows.map((u) => (
        <tr key={u.email}><td className={cn(td, "font-medium text-foreground")}>{u.name}</td><td className={cn(td, "text-muted-foreground")}>{u.email}</td>
          <td className={td}><select defaultValue={u.role} className="rounded-md border border-border bg-background px-2 py-1 text-xs"><option>Student</option><option>Instructor</option><option>Staff</option><option>Admin</option></select></td>
          <td className={td}><Badge tone={statusTone(u.status)}>{u.status}</Badge></td><td className={cn(td, "text-muted-foreground")}>{u.joined}</td><td className={td}><button className="text-sm font-semibold text-accent">Edit</button></td></tr>))}</Table>
    </Panel>
  );
}

export function AdminCourses() {
  return (
    <Panel title="Course catalogue" action={<button className={cn(btn.green, "px-4 py-2")}>Add course</button>}>
      <Table head={["Course", "Students", "Completion", "Rating", "Status", ""]}>{instructorCourses.map((c) => (
        <tr key={c.title}><td className={cn(td, "font-medium text-foreground")}>{c.title}</td><td className={td}>{c.students}</td><td className={td}>{c.completion}%</td><td className={td}>{c.rating || "—"}</td>
          <td className={td}><Badge tone={statusTone(c.status)}>{c.status}</Badge></td><td className={td}><button className="text-sm font-semibold text-accent">Manage</button></td></tr>))}</Table>
    </Panel>
  );
}
