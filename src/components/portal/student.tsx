import { useEffect, useState } from "react";
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { Link } from "@tanstack/react-router";
import { Award, BookOpen, CalendarDays, CheckCircle2, ChevronLeft, ChevronRight, Circle, Clock, Download, FileText, Megaphone, PlayCircle, ShieldCheck, Trophy, X } from "lucide-react";
import { Badge, Panel, Progress, StatCard, statusTone } from "./widgets";
import { announcements, certificates, enrolments, questions, schedule, student, syllabus } from "@/lib/portal-mock";
import { btn } from "@/components/site/ui";
import { cn } from "@/lib/utils";
import { learningService } from "@/lib/portal/learning-service";
import { useAuth } from "@/lib/portal/auth-context";

export function StudentOverview({ go }: { go: (t: string) => void }) {
  const { user } = useAuth();
  const learningQuery = useQuery({ queryKey: ["portal", "my-learning"], queryFn: () => learningService.myLearning() });
  const items = learningQuery.data?.data ?? [];
  const continueItem = items.find((item) => item.progress.percent < 100) ?? items[0];
  const completedLessons = items.reduce((sum, item) => sum + item.progress.completed, 0);
  const totalLessons = items.reduce((sum, item) => sum + item.progress.total, 0);
  return (
    <div className="space-y-6">
      <div className="rounded-xl hero-grid p-6 text-brand-dark-foreground">
        <p className="text-sm text-brand-dark-foreground/70">Welcome back,</p>
        <h2 className="text-2xl font-bold">{user?.name || student.name}</h2>
        <p className="mt-1 text-sm text-brand-dark-foreground/70">Account: {user?.email || "Student"}</p>
        {continueItem && <button onClick={() => go("lesson")} className={cn(btn.green, "mt-4")}><PlayCircle className="size-4" />Continue learning</button>}
      </div>
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard icon={BookOpen} label="Enrolled courses" value={learningQuery.isLoading ? "—" : String(items.length)} />
        <StatCard icon={CheckCircle2} label="Lessons completed" value={learningQuery.isLoading ? "—" : String(completedLessons)} note={`of ${totalLessons} total`} />
        <StatCard icon={Trophy} label="Completed courses" value={learningQuery.isLoading ? "—" : String(items.filter((item) => item.progress.completed_course).length)} />
        <StatCard icon={Award} label="Certificates" value="2" note="Mock data" />
      </div>
      <div className="grid gap-6 xl:grid-cols-3">
        <Panel title="My courses" className="xl:col-span-2" action={<button onClick={() => go("courses")} className="text-sm font-semibold text-accent">View all</button>}>
          <CourseList go={go} />
        </Panel>
        <div className="space-y-6">
          <Panel title="Upcoming">
            <ul className="space-y-4">{schedule.map((s) => (
              <li key={s.title} className="flex gap-3"><div className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent-soft text-accent"><CalendarDays className="size-4" /></div>
                <div className="min-w-0"><p className="text-sm font-semibold text-foreground">{s.title}</p><p className="text-xs text-muted-foreground">{s.date} · {s.time} · {s.place}</p></div></li>))}</ul>
          </Panel>
          <Panel title="Announcements">
            <ul className="space-y-3">{announcements.map((a) => (
              <li key={a.title} className="flex gap-3"><Megaphone className="mt-0.5 size-4 shrink-0 text-accent" /><div><p className="text-sm font-medium text-foreground">{a.title}</p><p className="text-xs text-muted-foreground">{a.date}</p></div></li>))}</ul>
          </Panel>
        </div>
      </div>
    </div>
  );
}

function CourseList({ go }: { go: (t: string) => void }) {
  const learningQuery = useQuery({ queryKey: ["portal", "my-learning"], queryFn: () => learningService.myLearning() });
  const items = learningQuery.data?.data ?? [];
  if (learningQuery.isLoading) return <p className="py-6 text-sm text-muted-foreground">Loading enrolled courses…</p>;
  if (learningQuery.isError) return <p role="alert" className="py-6 text-sm text-destructive">Could not load your learning courses.</p>;
  if (items.length === 0) return <p className="py-6 text-sm text-muted-foreground">You are not enrolled in any courses yet.</p>;
  return (
    <ul className="space-y-4">{items.map((item) => (
      <li key={item.id} className="rounded-lg border border-border p-4">
        <div className="flex flex-wrap items-center gap-3"><div className="flex size-12 items-center justify-center rounded-lg bg-accent-soft text-accent"><BookOpen className="size-5" /></div><div className="min-w-0 flex-1"><div className="flex flex-wrap items-center justify-between gap-2"><p className="font-semibold text-foreground">{item.course.title}</p><Badge tone={item.progress.completed_course ? "green" : "amber"}>{item.progress.completed_course ? "Completed" : "In Progress"}</Badge></div><p className="mt-1 text-xs text-muted-foreground">{item.progress.completed} / {item.progress.total} published lessons</p></div></div>
        <div className="mt-3 flex items-center gap-3"><Progress value={item.progress.percent} /><span className="text-xs font-semibold text-foreground">{item.progress.percent}%</span></div>
        <button onClick={() => go("lesson")} className="mt-3 text-sm font-semibold text-accent">{item.progress.percent === 100 ? "Review course →" : "Continue learning →"}</button>
      </li>))}</ul>
  );
}

export function StudentCourses({ go }: { go: (t: string) => void }) {
  return <div className="grid gap-6 lg:grid-cols-[2fr_1fr]"><Panel title="Enrolled courses"><CourseList go={go} /></Panel>
    <Panel title="Explore more"><p className="text-sm text-muted-foreground">Browse the full Worldison Academy catalogue.</p><Link to="/academy" className={cn(btn.dark, "mt-4 w-full")}>View courses</Link></Panel></div>;
}

export function StudentLesson() {
  const queryClient = useQueryClient();
  const [courseId, setCourseId] = useState<number | null>(null);
  const [lessonId, setLessonId] = useState<number | null>(null);
  const learningQuery = useQuery({ queryKey: ["portal", "my-learning"], queryFn: () => learningService.myLearning() });
  const enrolled = learningQuery.data?.data ?? [];

  useEffect(() => {
    if (courseId === null && enrolled.length > 0) {
      const item = enrolled.find((entry) => !entry.progress.completed_course) ?? enrolled[0]!;
      setCourseId(item.course.id);
    }
  }, [courseId, enrolled]);

  const courseQuery = useQuery({ queryKey: ["portal", "learning-course", courseId], queryFn: () => learningService.course(courseId!), enabled: !!courseId });
  useEffect(() => {
    if (lessonId === null && courseQuery.data?.data.resume_lesson_id) setLessonId(courseQuery.data.data.resume_lesson_id);
  }, [lessonId, courseQuery.data]);

  const lessonQuery = useQuery({ queryKey: ["portal", "learning-lesson", lessonId], queryFn: () => learningService.lesson(lessonId!), enabled: !!lessonId });
  const completeMutation = useMutation({
    mutationFn: () => learningService.completeLesson(lessonId!),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["portal", "learning-lesson", lessonId] });
      queryClient.invalidateQueries({ queryKey: ["portal", "learning-course", courseId] });
      queryClient.invalidateQueries({ queryKey: ["portal", "my-learning"] });
    },
  });

  if (learningQuery.isLoading) return <Panel title="Course player"><p className="py-8 text-sm text-muted-foreground">Loading your courses…</p></Panel>;
  if (learningQuery.isError) return <Panel title="Course player"><p role="alert" className="py-8 text-sm text-destructive">Could not load your enrolled courses.</p></Panel>;
  if (enrolled.length === 0) return <Panel title="Course player"><p className="py-8 text-sm text-muted-foreground">Enroll in a published course to start learning.</p></Panel>;
  if (courseQuery.isLoading || lessonQuery.isLoading) return <Panel title="Course player"><p className="py-8 text-sm text-muted-foreground">Loading course player…</p></Panel>;
  if (courseQuery.isError || lessonQuery.isError) return <Panel title="Course player"><p role="alert" className="py-8 text-sm text-destructive">You do not have access to this course or the lesson could not be loaded.</p></Panel>;

  const state = lessonQuery.data?.data;
  if (!state) return <Panel title="Course player"><p className="py-8 text-sm text-muted-foreground">No published lessons are available for this course.</p></Panel>;
  const lesson = state.lesson;
  const youtubeMatch = lesson.video_url?.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^?&]+)/);
  const youtubeUrl = youtubeMatch ? `https://www.youtube.com/embed/${youtubeMatch[1]}` : null;

  return (
    <div className="space-y-6">
      <Panel title="Selected course"><select value={courseId ?? ""} onChange={(event) => { const next = Number(event.target.value); setCourseId(next); setLessonId(null); }} className="w-full max-w-xl rounded-md border border-border bg-background px-3 py-2 text-sm">{enrolled.map((item) => <option key={item.course.id} value={item.course.id}>{item.course.title}</option>)}</select></Panel>
      <div className="grid gap-6 xl:grid-cols-[1fr_340px]">
        <div className="space-y-6">
          {youtubeUrl ? <iframe className="aspect-video w-full rounded-xl bg-brand-dark" src={youtubeUrl} title={lesson.title} allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowFullScreen /> : lesson.video_url ? <video className="aspect-video w-full rounded-xl bg-brand-dark" src={lesson.video_url} controls /> : <div className="flex aspect-video items-center justify-center rounded-xl bg-brand-dark text-brand-dark-foreground"><div className="text-center"><FileText className="mx-auto size-12 text-accent" /><p className="mt-3 text-sm text-brand-dark-foreground/70">Text lesson</p></div></div>}
          <Panel>
            <p className="text-xs font-semibold uppercase tracking-wide text-accent">{state.course.title}</p>
            <h2 className="mt-2 text-2xl font-bold text-foreground">{lesson.title}</h2>
            {lesson.description && <p className="mt-3 text-sm text-muted-foreground">{lesson.description}</p>}
            {lesson.content && <div className="mt-4 text-sm leading-relaxed text-muted-foreground [&_p]:mb-3" dangerouslySetInnerHTML={{ __html: lesson.content }} />}
            {lesson.attachments.length > 0 && <div className="mt-6"><p className="text-sm font-semibold text-foreground">Resources</p><div className="mt-2 flex flex-wrap gap-2">{lesson.attachments.map((resource) => <a key={resource.id} href={resource.url} target="_blank" rel="noreferrer" className="inline-flex items-center gap-2 rounded-md border border-border px-3 py-1.5 text-sm hover:bg-muted"><FileText className="size-4 text-accent" />{resource.file_name}<Download className="size-3.5" /></a>)}</div></div>}
            <div className="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-border pt-4">
              <button disabled={!state.previous_lesson_id} onClick={() => state.previous_lesson_id && setLessonId(state.previous_lesson_id)} className={cn(btn.outline, "disabled:opacity-50")}><ChevronLeft className="size-4" />Previous</button>
              <button disabled={lesson.completed || completeMutation.isPending} onClick={() => completeMutation.mutate()} className={lesson.completed ? btn.outline : btn.green}><CheckCircle2 className="size-4" />{completeMutation.isPending ? "Saving…" : lesson.completed ? "Completed" : "Mark as complete"}</button>
              <button disabled={!state.next_lesson_id} onClick={() => state.next_lesson_id && setLessonId(state.next_lesson_id)} className={cn(btn.dark, "disabled:opacity-50")}>Next<ChevronRight className="size-4" /></button>
            </div>
          </Panel>
        </div>
        <Panel title="Course content" action={<span className="text-xs text-muted-foreground">{state.progress.completed}/{state.progress.total}</span>}>
          <div className="mb-4"><Progress value={state.progress.percent} /><p className="mt-1 text-xs text-muted-foreground">{state.progress.percent}% complete</p></div>
          <div className="space-y-4">{state.curriculum.map((section) => <div key={section.id ?? "general"}><p className="text-sm font-semibold text-foreground">{section.title}</p><ul className="mt-2 space-y-1">{section.lessons.map((item) => <li key={item.id}><button onClick={() => setLessonId(item.id)} className={cn("flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-left text-sm", item.id === lesson.id ? "bg-accent-soft font-semibold text-accent" : "text-muted-foreground hover:bg-muted")}>{item.completed ? <CheckCircle2 className="size-4 shrink-0 text-accent" /> : <Circle className="size-4 shrink-0" />}{item.title}</button></li>)}</ul></div>)}</div>
        </Panel>
      </div>
    </div>
  );
}

export function StudentExam() {
  const [cur, setCur] = useState(0);
  const [ans, setAns] = useState<Record<number, number>>({});
  const [flag, setFlag] = useState<Set<number>>(new Set());
  const [submitted, setSubmitted] = useState(false);
  const [secs, setSecs] = useState(20 * 60);
  useEffect(() => { if (submitted) return; const t = setInterval(() => setSecs((s) => Math.max(0, s - 1)), 1000); return () => clearInterval(t); }, [submitted]);
  const correct = [1, 2, 1, 2, 1];
  const score = Object.entries(ans).filter(([q, a]) => correct[+q] === a).length;
  if (submitted) return (
    <Panel className="mx-auto max-w-2xl">
      <div className="text-center"><Trophy className="mx-auto size-12 text-accent" /><h2 className="mt-3 text-2xl font-bold text-foreground">Quiz submitted</h2>
        <p className="mt-1 text-muted-foreground">Module 5 — Risk Assessment Techniques</p>
        <p className="mt-4 text-4xl font-extrabold text-foreground">{Math.round((score / questions.length) * 100)}%</p>
        <p className="text-sm text-muted-foreground">{score} of {questions.length} correct · Pass mark 70%</p></div>
      <ul className="mt-6 space-y-2">{questions.map((q, i) => (
        <li key={i} className="flex items-start gap-3 rounded-lg border border-border p-3 text-sm">{ans[i] === correct[i] ? <CheckCircle2 className="size-5 shrink-0 text-accent" /> : <X className="size-5 shrink-0 text-red-600" />}
          <div><p className="font-medium text-foreground">{q.q}</p><p className="text-xs text-muted-foreground">Correct answer: {q.options[correct[i]!]}</p></div></li>))}</ul>
      <button onClick={() => { setSubmitted(false); setAns({}); setCur(0); setSecs(1200); }} className={cn(btn.outline, "mt-6 w-full")}>Retake quiz</button>
    </Panel>
  );
  const q = questions[cur]!;
  return (
    <div className="grid gap-6 xl:grid-cols-[1fr_300px]">
      <Panel>
        <div className="flex flex-wrap items-center justify-between gap-2"><p className="text-sm font-semibold text-accent">Question {cur + 1} of {questions.length}</p>
          <button onClick={() => { const f = new Set(flag); f.has(cur) ? f.delete(cur) : f.add(cur); setFlag(f); }} className="text-xs font-semibold text-muted-foreground hover:text-foreground">{flag.has(cur) ? "★ Flagged" : "☆ Flag for review"}</button></div>
        <h2 className="mt-3 text-xl font-bold text-foreground">{q.q}</h2>
        <div className="mt-5 space-y-3">{q.options.map((o, i) => (
          <label key={o} className={cn("flex cursor-pointer items-center gap-3 rounded-lg border p-4 text-sm transition-colors", ans[cur] === i ? "border-accent bg-accent-soft font-semibold text-foreground" : "border-border hover:bg-muted")}>
            <input type="radio" name={`q${cur}`} checked={ans[cur] === i} onChange={() => setAns({ ...ans, [cur]: i })} className="accent-[var(--accent)]" />{o}</label>))}</div>
        <div className="mt-6 flex justify-between gap-3">
          <button disabled={cur === 0} onClick={() => setCur(cur - 1)} className={cn(btn.outline, "disabled:opacity-50")}><ChevronLeft className="size-4" />Previous</button>
          {cur < questions.length - 1 ? <button onClick={() => setCur(cur + 1)} className={btn.dark}>Next<ChevronRight className="size-4" /></button>
            : <button onClick={() => setSubmitted(true)} className={btn.green}>Submit quiz</button>}
        </div>
      </Panel>
      <div className="space-y-6">
        <Panel><div className="flex items-center gap-3"><Clock className="size-5 text-accent" /><div><p className="text-xs text-muted-foreground">Time remaining</p><p className="text-2xl font-bold tabular-nums text-foreground">{String(Math.floor(secs / 60)).padStart(2, "0")}:{String(secs % 60).padStart(2, "0")}</p></div></div></Panel>
        <Panel title="Questions">
          <div className="grid grid-cols-5 gap-2">{questions.map((_, i) => (
            <button key={i} onClick={() => setCur(i)} className={cn("relative aspect-square rounded-md border text-sm font-semibold", i === cur ? "border-primary bg-primary text-primary-foreground" : ans[i] !== undefined ? "border-accent bg-accent-soft text-accent" : "border-border text-muted-foreground")}>
              {i + 1}{flag.has(i) && <span className="absolute -right-1 -top-1 size-2.5 rounded-full bg-amber-500" />}</button>))}</div>
          <p className="mt-4 text-xs text-muted-foreground">{Object.keys(ans).length} answered · {flag.size} flagged</p>
        </Panel>
      </div>
    </div>
  );
}

export function StudentCertificates() {
  const [view, setView] = useState<(typeof certificates)[number] | null>(null);
  return (
    <>
      <div className="grid gap-6 md:grid-cols-2">{certificates.map((c) => (
        <div key={c.id} className="rounded-xl border border-border bg-card p-6 shadow-xs">
          <div className="flex items-start justify-between gap-3"><div className="flex size-12 items-center justify-center rounded-xl bg-accent text-accent-foreground"><Award className="size-6" /></div><Badge tone={statusTone(c.grade)}>{c.grade}</Badge></div>
          <h3 className="mt-4 text-lg font-bold text-foreground">{c.course}</h3>
          <p className="mt-1 text-sm text-muted-foreground">Issued {c.issued}</p>
          <p className="mt-1 flex items-center gap-1.5 text-xs font-medium text-accent"><ShieldCheck className="size-3.5" />Verified · {c.id}</p>
          <div className="mt-5 flex gap-2"><button onClick={() => setView(c)} className={cn(btn.outline, "flex-1")}>Preview</button><button className={cn(btn.green, "flex-1")}><Download className="size-4" />PDF</button></div>
        </div>))}</div>
      {view && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" onClick={() => setView(null)}>
          <div className="relative w-full max-w-2xl rounded-xl bg-card p-2 shadow-xl" onClick={(e) => e.stopPropagation()}>
            <button aria-label="Close" onClick={() => setView(null)} className="absolute right-4 top-4 text-muted-foreground"><X className="size-5" /></button>
            <div className="rounded-lg border-4 border-double border-accent p-8 text-center sm:p-12">
              <p className="text-xs font-semibold uppercase tracking-[0.3em] text-accent">Worldison Academy</p>
              <h2 className="mt-4 text-3xl font-extrabold text-foreground">Certificate of Completion</h2>
              <p className="mt-6 text-sm text-muted-foreground">This certifies that</p>
              <p className="mt-2 text-2xl font-bold text-foreground">{student.name}</p>
              <p className="mt-4 text-sm text-muted-foreground">has successfully completed</p>
              <p className="mt-1 text-lg font-semibold text-foreground">{view.course}</p>
              <p className="mt-1 text-sm text-muted-foreground">with {view.grade} · {view.issued}</p>
              <p className="mt-8 text-xs text-muted-foreground">Certificate ID: {view.id}</p>
            </div>
          </div>
        </div>)}
    </>
  );
}
