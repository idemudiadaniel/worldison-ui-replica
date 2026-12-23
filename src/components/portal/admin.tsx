import { useState } from "react";
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { Activity, BookOpen, ClipboardList, GraduationCap, Users, X } from "lucide-react";
import { Badge, Panel, StatCard, Table, statusTone, td } from "./widgets";
import { activity, enrolmentTrend, instructorCourses, serviceRequests } from "@/lib/portal-mock";
import { FilterPills } from "@/components/site/FilterPills";
import { btn } from "@/components/site/ui";
import { cn } from "@/lib/utils";
import { portalAdminUsersService } from "@/lib/portal/auth-service";
import { academyCourseService } from "@/lib/portal/course-service";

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
  const [search, setSearch] = useState("");
  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [newRoles, setNewRoles] = useState<string[]>(["student"]);
  const queryClient = useQueryClient();
  const usersQuery = useQuery({
    queryKey: ["portal", "admin-users", role, search],
    queryFn: () => portalAdminUsersService.list({ role: role === "All" ? undefined : role.toLowerCase(), search: search || undefined }),
  });
  const createMutation = useMutation({
    mutationFn: () => portalAdminUsersService.create({ name, email, password, roles: newRoles }),
    onSuccess: () => {
      setName(""); setEmail(""); setPassword(""); setNewRoles(["student"]);
      queryClient.invalidateQueries({ queryKey: ["portal", "admin-users"] });
    },
  });
  const updateMutation = useMutation({
    mutationFn: ({ id, roles }: { id: number; roles: string[] }) => portalAdminUsersService.update(id, { roles }),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ["portal", "admin-users"] }),
  });
  const deactivateMutation = useMutation({
    mutationFn: (id: number) => portalAdminUsersService.deactivate(id),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ["portal", "admin-users"] }),
  });

  const rows = usersQuery.data?.data ?? [];
  return (
    <div className="space-y-6">
      <Panel title="Create user">
        <form className="grid gap-3 md:grid-cols-2" onSubmit={(event) => { event.preventDefault(); createMutation.mutate(); }}>
          <input value={name} onChange={(event) => setName(event.target.value)} required placeholder="Full name" className="rounded-md border border-border bg-background px-3 py-2 text-sm" />
          <input value={email} onChange={(event) => setEmail(event.target.value)} required type="email" placeholder="Email" className="rounded-md border border-border bg-background px-3 py-2 text-sm" />
          <input value={password} onChange={(event) => setPassword(event.target.value)} required type="password" minLength={8} placeholder="Temporary password" className="rounded-md border border-border bg-background px-3 py-2 text-sm" />
          <fieldset className="flex flex-wrap items-center gap-4 rounded-md border border-border px-3 py-2 text-sm">
            <legend className="px-1 text-xs text-muted-foreground">Roles</legend>
            {["student", "instructor", "admin"].map((item) => (
              <label key={item} className="flex items-center gap-2 capitalize"><input type="checkbox" checked={newRoles.includes(item)} onChange={(event) => setNewRoles(event.target.checked ? [...newRoles, item] : newRoles.filter((roleName) => roleName !== item))} />{item}</label>
            ))}
          </fieldset>
          <div className="md:col-span-2"><button disabled={createMutation.isPending || newRoles.length === 0} className={cn(btn.green, "px-4 py-2 disabled:opacity-60")}>{createMutation.isPending ? "Creating…" : "Create user"}</button></div>
          {createMutation.isError && <p role="alert" className="text-sm text-destructive md:col-span-2">{createMutation.error instanceof Error ? createMutation.error.message : "Could not create user."}</p>}
        </form>
      </Panel>
      <Panel title="Users" action={<div className="flex flex-wrap gap-2"><input value={search} onChange={(event) => setSearch(event.target.value)} placeholder="Search users…" className="w-44 rounded-md border border-border bg-background px-3 py-1.5 text-sm" /><FilterPills size="sm" options={["All", "Student", "Instructor", "Admin"]} value={role} onChange={setRole} /></div>}>
        {usersQuery.isLoading ? <p className="py-8 text-center text-sm text-muted-foreground">Loading users…</p> : usersQuery.isError ? <p className="py-8 text-center text-sm text-destructive">Could not load users. Confirm you are signed in as an admin.</p> : rows.length === 0 ? <p className="py-8 text-center text-sm text-muted-foreground">No users found.</p> : (
          <Table head={["Name", "Email", "Roles", "Status", ""]}>{rows.map((user) => (
            <tr key={user.id}><td className={cn(td, "font-medium text-foreground")}>{user.name}</td><td className={cn(td, "text-muted-foreground")}>{user.email}</td>
              <td className={td}><select value={user.roles.includes("admin") ? "admin" : user.roles.includes("instructor") ? "instructor" : "student"} onChange={(event) => updateMutation.mutate({ id: user.id, roles: [event.target.value] })} className="rounded-md border border-border bg-background px-2 py-1 text-xs"><option value="student">Student</option><option value="instructor">Instructor</option><option value="admin">Admin</option></select></td>
              <td className={td}><Badge tone={user.is_active ? "green" : "red"}>{user.is_active ? "Active" : "Deactivated"}</Badge></td><td className={td}>{user.is_active && <button disabled={deactivateMutation.isPending} onClick={() => deactivateMutation.mutate(user.id)} className="text-sm font-semibold text-red-600">Deactivate</button>}</td></tr>))}</Table>
        )}
      </Panel>
    </div>
  );
}

export function AdminCourses({ onEdit, onCreate }: { onEdit?: (id: number) => void; onCreate?: () => void }) {
  const queryClient = useQueryClient();
  const coursesQuery = useQuery({ queryKey: ["portal", "courses", "admin"], queryFn: () => academyCourseService.list() });
  const archiveMutation = useMutation({
    mutationFn: (id: number) => academyCourseService.archive(id),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ["portal", "courses"] }),
  });
  const courses = coursesQuery.data?.data ?? [];
  return (
    <Panel title="Course catalogue" action={<button onClick={onCreate} className={cn(btn.green, "px-4 py-2")}>Add course</button>}>
      {coursesQuery.isLoading ? <p className="py-8 text-sm text-muted-foreground">Loading courses…</p> : coursesQuery.isError ? <p role="alert" className="py-8 text-sm text-destructive">Could not load courses. Confirm you are signed in as an admin.</p> : courses.length === 0 ? <p className="py-8 text-sm text-muted-foreground">No courses have been created.</p> : (
        <Table head={["Course", "Instructor", "Category", "Price", "Status", ""]}>{courses.map((course) => (
          <tr key={course.id}><td className={cn(td, "font-medium text-foreground")}>{course.title}<p className="text-xs text-muted-foreground">{course.lesson_count ?? 0} lessons</p></td><td className={td}>{course.instructor_name}</td><td className={td}>{course.category || "—"}</td><td className={td}>{course.type === "paid" ? `₦${Number(course.price).toLocaleString("en-NG")}` : "Free"}{course.price_status === "pending" && <p className="text-xs text-amber-700">Approval pending</p>}</td>
            <td className={td}><Badge tone={statusTone(course.status)}>{course.status}</Badge></td><td className={td}><div className="flex gap-3"><button onClick={() => onEdit?.(course.id)} className="text-sm font-semibold text-accent">Edit</button>{course.status !== "archived" && <button disabled={archiveMutation.isPending} onClick={() => archiveMutation.mutate(course.id)} className="text-sm font-semibold text-red-600">Archive</button>}</div></td></tr>))}</Table>
      )}
      {archiveMutation.isError && <p role="alert" className="mt-3 text-sm text-destructive">Could not archive course.</p>}
    </Panel>
  );
}
