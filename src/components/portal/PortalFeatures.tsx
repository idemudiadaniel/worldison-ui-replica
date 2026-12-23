import { useEffect, useState } from "react";
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { Award, BookOpen, CreditCard, FolderTree, LayoutDashboard, ReceiptText, ShieldCheck, UserCog, Users } from "lucide-react";
import { portalMockService } from "@/lib/portal/service";
import { Badge, Panel, Progress, StatCard, Table, statusTone, td } from "./widgets";
import { btn } from "@/components/site/ui";
import { cn } from "@/lib/utils";
import { academyCategoryService, academyCourseService, academyCurriculumService, type CourseInput } from "@/lib/portal/course-service";
import { portalAdminUsersService } from "@/lib/portal/auth-service";

function formatMoney(value: number) {
  return `₦${value.toLocaleString("en-NG")}`;
}

export function StudentPayments() {
  const { data, isLoading } = useQuery({ queryKey: ["portal", "payments"], queryFn: () => portalMockService.payments() });
  const payments = data?.data.items ?? [];
  if (isLoading) return <Panel title="Payment history"><p className="text-sm text-muted-foreground">Loading payments…</p></Panel>;
  return (
    <Panel title="Payment history">
      {payments.length === 0 ? <p className="py-8 text-center text-sm text-muted-foreground">No payments yet.</p> : (
        <Table head={["Reference", "Course", "Amount", "Method", "Status", "Date"]}>{payments.map((payment) => (
          <tr key={payment.id}><td className={cn(td, "font-mono text-xs")}>{payment.reference}</td><td className={td}>{payment.courseTitle}</td><td className={td}>{formatMoney(payment.amount)}</td><td className={td}>{payment.method}</td><td className={td}><Badge tone={statusTone(payment.status)}>{payment.status}</Badge></td><td className={cn(td, "text-muted-foreground")}>{payment.createdAt}</td></tr>
        ))}</Table>
      )}
    </Panel>
  );
}

export function StudentProfile() {
  return (
    <div className="grid gap-6 lg:grid-cols-3">
      <Panel title="Profile" className="lg:col-span-2">
        <form className="grid gap-4 sm:grid-cols-2">
          <label className="text-sm font-semibold text-foreground">Full name<input className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" defaultValue="Osaze Ehigie" /></label>
          <label className="text-sm font-semibold text-foreground">Email<input type="email" className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" defaultValue="osaze.e@example.com" /></label>
          <label className="text-sm font-semibold text-foreground sm:col-span-2">Bio<textarea rows={4} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" defaultValue="HSE student at Worldison Academy." /></label>
          <div className="sm:col-span-2"><button type="button" className={btn.green}>Save profile</button></div>
        </form>
      </Panel>
      <Panel title="Account security"><p className="text-sm text-muted-foreground">Password and account security are not yet available in the React portal.</p><button type="button" className={cn(btn.outline, "mt-4 w-full")}>Change password</button></Panel>
    </div>
  );
}

export function InstructorCurriculumBuilder() {
  const queryClient = useQueryClient();
  const [courseId, setCourseId] = useState("");
  const [sectionTitle, setSectionTitle] = useState("");
  const [lessonTitles, setLessonTitles] = useState<Record<number, string>>({});
  const [videoFiles, setVideoFiles] = useState<Record<number, File | undefined>>({});
  const [resourceFiles, setResourceFiles] = useState<Record<number, File | undefined>>({});
  const coursesQuery = useQuery({ queryKey: ["portal", "courses", "mine"], queryFn: () => academyCourseService.list() });
  const courses = coursesQuery.data?.data ?? [];
  useEffect(() => {
    if (!courseId && courses.length) setCourseId(String(courses[0]!.id));
  }, [courseId, courses]);
  const selectedCourseId = courseId ? Number(courseId) : undefined;
  const courseQuery = useQuery({ queryKey: ["portal", "course", selectedCourseId], queryFn: () => academyCourseService.detail(selectedCourseId!), enabled: !!selectedCourseId });
  const refresh = () => {
    queryClient.invalidateQueries({ queryKey: ["portal", "course", selectedCourseId] });
    queryClient.invalidateQueries({ queryKey: ["portal", "courses"] });
  };
  const createSection = useMutation({ mutationFn: () => academyCurriculumService.createSection(selectedCourseId!, { title: sectionTitle }), onSuccess: () => { setSectionTitle(""); refresh(); } });
  const renameSection = useMutation({ mutationFn: ({ id, title }: { id: number; title: string }) => academyCurriculumService.updateSection(id, { title }), onSuccess: refresh });
  const deleteSection = useMutation({ mutationFn: academyCurriculumService.deleteSection, onSuccess: refresh });
  const createLesson = useMutation({
    mutationFn: ({ sectionId, title }: { sectionId: number; title: string }) => academyCurriculumService.createLesson(selectedCourseId!, {
      title,
      outline_id: sectionId,
      lesson_type: videoFiles[sectionId] ? "mixed" : "text",
      status: "draft",
      ...(videoFiles[sectionId] ? { video_file: videoFiles[sectionId] } : {}),
      ...(resourceFiles[sectionId] ? { attachments: [resourceFiles[sectionId]] } : {}),
    }),
    onSuccess: (_, variables) => { setLessonTitles({ ...lessonTitles, [variables.sectionId]: "" }); setVideoFiles({ ...videoFiles, [variables.sectionId]: undefined }); setResourceFiles({ ...resourceFiles, [variables.sectionId]: undefined }); refresh(); },
  });
  const updateLesson = useMutation({ mutationFn: ({ id, status }: { id: number; status: "draft" | "published" }) => academyCurriculumService.updateLesson(id, { status }), onSuccess: refresh });
  const deleteLesson = useMutation({ mutationFn: academyCurriculumService.deleteLesson, onSuccess: refresh });
  const sections = courseQuery.data?.data.outlines ?? [];

  return (
    <div className="space-y-6">
      <Panel title="Course curriculum">
        {coursesQuery.isLoading ? <p className="text-sm text-muted-foreground">Loading courses…</p> : courses.length === 0 ? <p className="text-sm text-muted-foreground">Create a course before adding its curriculum.</p> : <label className="block max-w-xl text-sm font-semibold text-foreground">Course<select value={courseId} onChange={(event) => setCourseId(event.target.value)} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2">{courses.map((course) => <option key={course.id} value={course.id}>{course.title}</option>)}</select></label>}
        {selectedCourseId && <form className="mt-5 flex flex-wrap gap-2" onSubmit={(event) => { event.preventDefault(); createSection.mutate(); }}><input required value={sectionTitle} onChange={(event) => setSectionTitle(event.target.value)} placeholder="New section title" className="min-w-0 flex-1 rounded-md border border-border bg-background px-3 py-2 text-sm" /><button disabled={createSection.isPending} className={cn(btn.green, "px-4 py-2")}>Add section</button></form>}
      </Panel>
      {courseQuery.isLoading && <Panel><p className="text-sm text-muted-foreground">Loading curriculum…</p></Panel>}
      {courseQuery.isError && <Panel><p role="alert" className="text-sm text-destructive">Could not load this course curriculum.</p></Panel>}
      {sections.map((section, sectionIndex) => (
        <Panel key={section.id} title={`Section ${sectionIndex + 1}`}>
          <div className="flex flex-wrap gap-2">
            <input aria-label="Section title" defaultValue={section.title} onBlur={(event) => { if (event.target.value.trim() && event.target.value !== section.title) renameSection.mutate({ id: section.id, title: event.target.value.trim() }); }} className="min-w-0 flex-1 rounded-md border border-border bg-background px-3 py-2 text-sm font-semibold" />
            <button disabled={sectionIndex === 0} onClick={() => academyCurriculumService.reorderSections(selectedCourseId!, sections.map((item, index) => index === sectionIndex ? sections[index - 1]!.id : index === sectionIndex - 1 ? section.id : item.id)).then(refresh)} className={btn.outline} aria-label="Move section up">Move up</button>
            <button onClick={() => deleteSection.mutate(section.id)} className={btn.outline}>Delete section</button>
          </div>
          <ul className="mt-4 space-y-2">{(section.lessons ?? []).map((lesson, lessonIndex) => (
            <li key={lesson.id} className="flex flex-wrap items-center gap-2 rounded-md bg-muted px-3 py-2 text-sm">
              <span className="min-w-0 flex-1 text-foreground">{lesson.title}</span><Badge tone={lesson.status === "published" ? "green" : "amber"}>{lesson.status}</Badge>
              <select aria-label={`Set ${lesson.title} status`} value={lesson.status} onChange={(event) => updateLesson.mutate({ id: lesson.id, status: event.target.value as "draft" | "published" })} className="rounded border border-border bg-background px-2 py-1 text-xs"><option value="draft">Draft</option><option value="published">Published</option></select>
              <button disabled={lessonIndex === 0} onClick={() => academyCurriculumService.reorderLessons(selectedCourseId!, section.lessons!.map((item, index) => index === lessonIndex ? section.lessons![index - 1]!.id : index === lessonIndex - 1 ? lesson.id : item.id)).then(refresh)} className="text-xs font-semibold text-accent">Move up</button>
              <button onClick={() => deleteLesson.mutate(lesson.id)} className="text-xs font-semibold text-red-600">Delete</button>
              {lesson.attachments.map((file) => <a key={file.id} href={file.url} target="_blank" rel="noreferrer" className="text-xs text-accent underline">{file.file_name}</a>)}
            </li>
          ))}</ul>
          <form className="mt-4 grid gap-2 md:grid-cols-2" onSubmit={(event) => { event.preventDefault(); createLesson.mutate({ sectionId: section.id, title: lessonTitles[section.id] ?? "" }); }}>
            <input required value={lessonTitles[section.id] ?? ""} onChange={(event) => setLessonTitles({ ...lessonTitles, [section.id]: event.target.value })} placeholder="New lesson title" className="rounded-md border border-border bg-background px-3 py-2 text-sm" />
            <button disabled={createLesson.isPending} className={cn(btn.green, "px-4 py-2")}>Add draft lesson</button>
            <label className="text-xs text-muted-foreground">Video file (MP4/WebM/Ogg, up to 200 MB)<input type="file" accept="video/mp4,video/webm,video/ogg" onChange={(event) => setVideoFiles({ ...videoFiles, [section.id]: event.target.files?.[0] })} className="mt-1 block w-full text-sm" /></label>
            <label className="text-xs text-muted-foreground">Lesson resource (PDF/Office/image, up to 20 MB)<input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.csv,.jpg,.jpeg,.png,.webp" onChange={(event) => setResourceFiles({ ...resourceFiles, [section.id]: event.target.files?.[0] })} className="mt-1 block w-full text-sm" /></label>
          </form>
        </Panel>
      ))}
      {(createSection.isError || renameSection.isError || deleteSection.isError || createLesson.isError || updateLesson.isError || deleteLesson.isError) && <p role="alert" className="text-sm text-destructive">A curriculum change failed. Check your course permissions and the uploaded file types.</p>}
    </div>
  );
}

export function InstructorCourseEditor({ courseId, adminMode = false, onSaved }: { courseId?: number | null; adminMode?: boolean; onSaved?: () => void }) {
  const queryClient = useQueryClient();
  const courseQuery = useQuery({ queryKey: ["portal", "course", courseId], queryFn: () => academyCourseService.detail(courseId!), enabled: !!courseId });
  const categoriesQuery = useQuery({ queryKey: ["portal", "categories"], queryFn: () => academyCategoryService.list() });
  const instructorsQuery = useQuery({ queryKey: ["portal", "admin-users", "instructors"], queryFn: () => portalAdminUsersService.list({ role: "instructor", per_page: 100 }), enabled: adminMode });
  const [title, setTitle] = useState("");
  const [categoryId, setCategoryId] = useState("");
  const [description, setDescription] = useState("");
  const [type, setType] = useState<"free" | "paid">("free");
  const [price, setPrice] = useState("0");
  const [status, setStatus] = useState<"draft" | "published" | "archived">("draft");
  const [instructorId, setInstructorId] = useState("");
  const [thumbnail, setThumbnail] = useState<File | null>(null);
  const course = courseQuery.data?.data;

  useEffect(() => {
    if (!course) return;
    setTitle(course.title);
    setCategoryId(course.category_id ? String(course.category_id) : "");
    setDescription(course.description || "");
    setType(course.type);
    setPrice(String(course.price));
    setStatus(course.status);
    setInstructorId(String(course.instructor_id));
  }, [course]);

  const saveMutation = useMutation({
    mutationFn: (input: CourseInput) => courseId ? academyCourseService.update(courseId, input) : academyCourseService.create(input),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["portal", "courses"] });
      queryClient.invalidateQueries({ queryKey: ["portal", "course", courseId] });
      onSaved?.();
    },
  });

  function save(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const input: CourseInput = {
      title,
      category_id: categoryId ? Number(categoryId) : null,
      description,
      type,
      price: type === "paid" ? Number(price) : 0,
      status,
      ...(adminMode && instructorId ? { instructor_id: Number(instructorId) } : {}),
      ...(thumbnail ? { thumbnail } : {}),
    };
    saveMutation.mutate(input);
  }

  return (
    <Panel title={courseId ? "Edit course" : "Course setup"}>
      {courseQuery.isError || categoriesQuery.isError ? <p role="alert" className="text-sm text-destructive">Could not load course setup data.</p> : null}
      {courseId && courseQuery.isLoading ? <p className="text-sm text-muted-foreground">Loading course…</p> : <form onSubmit={save} className="grid gap-4 md:grid-cols-2">
        <label className="text-sm font-semibold text-foreground md:col-span-2">Course title<input required maxLength={255} value={title} onChange={(event) => setTitle(event.target.value)} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" /></label>
        <label className="text-sm font-semibold text-foreground">Category<select value={categoryId} onChange={(event) => setCategoryId(event.target.value)} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2"><option value="">Uncategorized</option>{(categoriesQuery.data?.data ?? []).map((category) => <option key={category.id} value={category.id}>{category.name}</option>)}</select></label>
        <label className="text-sm font-semibold text-foreground">Course type<select value={type} onChange={(event) => setType(event.target.value as "free" | "paid")} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2"><option value="free">Free</option><option value="paid">Paid</option></select></label>
        {type === "paid" && <label className="text-sm font-semibold text-foreground">Price (₦)<input required type="number" min="0" step="0.01" value={price} onChange={(event) => setPrice(event.target.value)} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" /></label>}
        <label className="text-sm font-semibold text-foreground">Publication status<select value={status} onChange={(event) => setStatus(event.target.value as typeof status)} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2"><option value="draft">Draft</option><option value="published">Published</option><option value="archived">Archived</option></select></label>
        {adminMode && <label className="text-sm font-semibold text-foreground">Instructor<select required value={instructorId} onChange={(event) => setInstructorId(event.target.value)} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2"><option value="">Select instructor</option>{(instructorsQuery.data?.data ?? []).map((instructor) => <option key={instructor.id} value={instructor.id}>{instructor.name} · {instructor.email}</option>)}</select></label>}
        <label className="text-sm font-semibold text-foreground md:col-span-2">Description<textarea rows={5} maxLength={20000} value={description} onChange={(event) => setDescription(event.target.value)} className="mt-1 w-full rounded-md border border-border bg-background px-3 py-2" /></label>
        <label className="text-sm font-semibold text-foreground md:col-span-2">Course thumbnail<input type="file" accept="image/jpeg,image/png,image/webp" onChange={(event) => setThumbnail(event.target.files?.[0] ?? null)} className="mt-1 block w-full rounded-md border border-border bg-background px-3 py-2 text-sm" />{course?.thumbnail_url && <img src={course.thumbnail_url} alt="Current course thumbnail" className="mt-3 h-28 w-48 rounded-md object-cover" />}</label>
        {type === "paid" && !adminMode && <p className="text-sm text-amber-700 md:col-span-2">Paid course pricing is submitted for administrator approval, matching the current Academy workflow.</p>}
        {saveMutation.isError && <p role="alert" className="text-sm text-destructive md:col-span-2">{saveMutation.error instanceof Error ? saveMutation.error.message : "Could not save course."}</p>}
        <div className="flex gap-2 md:col-span-2"><button type="submit" disabled={saveMutation.isPending || (adminMode && !instructorId)} className={cn(btn.green, "disabled:opacity-60")}>{saveMutation.isPending ? "Saving…" : courseId ? "Save changes" : "Create course"}</button><button type="button" onClick={onSaved} className={btn.outline}>Cancel</button></div>
      </form>
      }
    </Panel>
  );
}

export function InstructorEarnings() {
  const { data } = useQuery({ queryKey: ["portal", "earnings"], queryFn: () => portalMockService.earnings() });
  const earnings = data?.data ?? { available: 1240000, pending: 390000, paid: 2800000 };
  return (
    <div className="space-y-6">
      <div className="grid gap-4 md:grid-cols-3"><StatCard icon={CreditCard} label="Available" value={formatMoney(earnings.available)} /><StatCard icon={ReceiptText} label="Pending payout" value={formatMoney(earnings.pending)} /><StatCard icon={Award} label="Paid to date" value={formatMoney(earnings.paid)} /></div>
      <Panel title="Payout history"><p className="text-sm text-muted-foreground">Payout transactions will be loaded from Laravel. Mock earnings are illustrative only.</p></Panel>
    </div>
  );
}

export function AdminEnrollmentManagement() {
  const { data, isLoading } = useQuery({ queryKey: ["portal", "enrollments"], queryFn: () => portalMockService.enrollments() });
  const rows = data?.data.items ?? [];
  return <Panel title="Enrollments">{isLoading ? <p className="text-sm text-muted-foreground">Loading enrollments…</p> : <Table head={["Student", "Course", "Progress", "Status", "Enrolled"]}>{rows.map((row) => <tr key={row.id}><td className={cn(td, "font-medium text-foreground")}>{row.studentName}</td><td className={td}>{row.courseTitle}</td><td className={td}><div className="flex w-40 items-center gap-2"><Progress value={row.progress} /><span className="text-xs">{row.progress}%</span></div></td><td className={td}><Badge tone={statusTone(row.status)}>{row.status}</Badge></td><td className={cn(td, "text-muted-foreground")}>{row.enrolledAt}</td></tr>)}</Table>}</Panel>;
}

export function AdminPaymentManagement() {
  const { data, isLoading } = useQuery({ queryKey: ["portal", "payments"], queryFn: () => portalMockService.payments() });
  const rows = data?.data.items ?? [];
  return <Panel title="Payments">{isLoading ? <p className="text-sm text-muted-foreground">Loading payments…</p> : <Table head={["Reference", "Student", "Course", "Amount", "Method", "Status"]}>{rows.map((row) => <tr key={row.id}><td className={cn(td, "font-mono text-xs")}>{row.reference}</td><td className={td}>{row.studentName}</td><td className={td}>{row.courseTitle}</td><td className={td}>{formatMoney(row.amount)}</td><td className={td}>{row.method}</td><td className={td}><Badge tone={statusTone(row.status)}>{row.status}</Badge></td></tr>)}</Table>}</Panel>;
}

export function AdminCertificateManagement() {
  const { data, isLoading } = useQuery({ queryKey: ["portal", "certificates"], queryFn: () => portalMockService.certificates() });
  const rows = data?.data.items ?? [];
  return <Panel title="Certificate requests">{isLoading ? <p className="text-sm text-muted-foreground">Loading certificate requests…</p> : <Table head={["Code", "Student", "Course", "Status", "Action"]}>{rows.map((row) => <tr key={row.id}><td className={cn(td, "font-mono text-xs")}>{row.code}</td><td className={td}>{row.studentName}</td><td className={td}>{row.courseTitle}</td><td className={td}><Badge tone={statusTone(row.status)}>{row.status}</Badge></td><td className={td}>{row.status === "pending" ? <div className="flex gap-2"><button className="text-sm font-semibold text-accent">Approve</button><button className="text-sm font-semibold text-red-600">Reject</button></div> : <button className="text-sm font-semibold text-muted-foreground">View</button>}</td></tr>)}</Table>}</Panel>;
}

export function AdminCategoriesAndContent() {
  const [tab, setTab] = useState("Categories");
  const [categoryName, setCategoryName] = useState("");
  const [categoryEdits, setCategoryEdits] = useState<Record<number, string>>({});
  const queryClient = useQueryClient();
  const categoriesQuery = useQuery({ queryKey: ["portal", "categories"], queryFn: () => academyCategoryService.list(), enabled: tab === "Categories" });
  const createCategory = useMutation({ mutationFn: () => academyCategoryService.create(categoryName), onSuccess: () => { setCategoryName(""); queryClient.invalidateQueries({ queryKey: ["portal", "categories"] }); } });
  const updateCategory = useMutation({ mutationFn: ({ id, name }: { id: number; name: string }) => academyCategoryService.update(id, name), onSuccess: () => queryClient.invalidateQueries({ queryKey: ["portal", "categories"] }) });
  const deleteCategory = useMutation({ mutationFn: (id: number) => academyCategoryService.remove(id), onSuccess: () => queryClient.invalidateQueries({ queryKey: ["portal", "categories"] }) });
  return (
    <div className="space-y-6">
      <Panel title="Website content" action={<div className="flex gap-2">{["Categories", "Pages"].map((item) => <button key={item} onClick={() => setTab(item)} className={cn("rounded-md px-3 py-1.5 text-sm", tab === item ? "bg-accent text-accent-foreground" : "bg-muted text-muted-foreground")}>{item}</button>)}</div>}>
        {tab === "Categories" ? <div className="space-y-4">
          <form className="flex flex-wrap gap-2" onSubmit={(event) => { event.preventDefault(); createCategory.mutate(); }}><input value={categoryName} onChange={(event) => setCategoryName(event.target.value)} required maxLength={100} placeholder="New category name" className="min-w-0 flex-1 rounded-md border border-border bg-background px-3 py-2 text-sm" /><button disabled={createCategory.isPending} className={cn(btn.green, "px-4 py-2")}>Add category</button></form>
          {categoriesQuery.isLoading ? <p className="py-4 text-sm text-muted-foreground">Loading categories…</p> : categoriesQuery.isError ? <p role="alert" className="py-4 text-sm text-destructive">Could not load categories. Confirm administrator access.</p> : (categoriesQuery.data?.data.length ?? 0) === 0 ? <p className="py-4 text-sm text-muted-foreground">No categories yet.</p> : <Table head={["Category", "Courses", ""]}>{categoriesQuery.data?.data.map((category) => <tr key={category.id}><td className={td}><input aria-label={`Category ${category.name}`} value={categoryEdits[category.id] ?? category.name} onChange={(event) => setCategoryEdits({ ...categoryEdits, [category.id]: event.target.value })} className="w-full max-w-sm rounded-md border border-border bg-background px-2 py-1.5" /></td><td className={td}>{category.courses_count ?? 0}</td><td className={td}><div className="flex gap-3"><button onClick={() => updateCategory.mutate({ id: category.id, name: categoryEdits[category.id] ?? category.name })} className="text-sm font-semibold text-accent">Save</button><button onClick={() => deleteCategory.mutate(category.id)} className="text-sm font-semibold text-red-600">Delete</button></div></td></tr>)}</Table>}
          {(createCategory.isError || updateCategory.isError || deleteCategory.isError) && <p role="alert" className="text-sm text-destructive">Could not save this category. Check for duplicate names and retry.</p>}
        </div> : <Table head={["Page", "Updated", "Status"]}><tr><td className={td}>About Worldison</td><td className={td}>2026-10-01</td><td className={td}><Badge tone="green">Published</Badge></td></tr></Table>}
      </Panel>
    </div>
  );
}

export function AdminReportsAndLogs() {
  return (
    <div className="grid gap-6 lg:grid-cols-2">
      <Panel title="Reports"><div className="space-y-3"><button className="flex w-full items-center gap-3 rounded-lg border border-border px-4 py-3 text-sm text-foreground hover:bg-muted"><LayoutDashboard className="size-4 text-accent" />Enrollment report</button><button className="flex w-full items-center gap-3 rounded-lg border border-border px-4 py-3 text-sm text-foreground hover:bg-muted"><CreditCard className="size-4 text-accent" />Payment reconciliation</button><button className="flex w-full items-center gap-3 rounded-lg border border-border px-4 py-3 text-sm text-foreground hover:bg-muted"><Users className="size-4 text-accent" />Instructor performance</button></div></Panel>
      <Panel title="Administrative activity"><ul className="space-y-3 text-sm text-muted-foreground"><li>Certificate WSC-FS-2026-0381 approved</li><li>Instructor David Omoruyi approved</li><li>Course HSE Level 3 published</li></ul></Panel>
    </div>
  );
}

export function StaffProposedPortal() {
  return (
    <div className="space-y-6">
      <Panel title="Business decision required"><p className="text-sm text-muted-foreground">The PHP application has no staff role or staff permission model. This preview proposes scoped operational workspaces only. Staff must not inherit administrator privileges.</p></Panel>
      <div className="grid gap-4 md:grid-cols-2">
        <Panel title="Proposed modules"><ul className="space-y-3 text-sm text-muted-foreground"><li className="flex items-center gap-2"><FolderTree className="size-4 text-accent" />Assigned service requests</li><li className="flex items-center gap-2"><ShieldCheck className="size-4 text-accent" />Certificate intake queue</li><li className="flex items-center gap-2"><UserCog className="size-4 text-accent" />Student support tickets</li></ul></Panel>
        <Panel title="Permissions pending approval"><p className="text-sm text-muted-foreground">A developer and business owner must define view, edit, approve and export permissions for each staff team.</p></Panel>
      </div>
    </div>
  );
}
