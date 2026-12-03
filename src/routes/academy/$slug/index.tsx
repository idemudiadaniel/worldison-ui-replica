import { createFileRoute, Link, notFound } from "@tanstack/react-router";
import { ArrowRight, Award, BookOpen, Calendar, CheckCircle2, ClipboardCheck, Clock, FileText, GraduationCap, Lock, RefreshCw, TrendingUp, Users } from "lucide-react";
import { Container, Prose, btn } from "@/components/site/ui";
import { courses } from "@/lib/content";
import { pageHead } from "@/lib/site";

export const Route = createFileRoute("/academy/$slug/")({
  loader: ({ params }) => {
    const c = courses.find((s) => s.slug === params.slug);
    if (!c) throw notFound();
    return c;
  },
  head: ({ loaderData }) => loaderData
    ? { meta: [...pageHead(`${loaderData.title} — Worldison Academy`, loaderData.subtitle).meta, { property: "og:image", content: loaderData.image }, { name: "twitter:image", content: loaderData.image }] }
    : { meta: [{ title: "Course — Worldison Academy" }, { name: "robots", content: "noindex" }] },
  component: CourseDetail,
  notFoundComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">Course not found</h1></Container>,
  errorComponent: () => <Container className="py-24 text-center"><h1 className="text-2xl font-bold">This page didn't load</h1></Container>,
});

const assessIcons = [FileText, ClipboardCheck, Award, RefreshCw];

function NumberedRow({ n, children, locked = false }: { n: number; children: string; locked?: boolean }) {
  return (
    <div className="flex items-center gap-4 rounded-lg border border-border bg-card px-4 py-3.5 text-sm font-medium shadow-xs">
      <span className="flex size-7 shrink-0 items-center justify-center rounded-md bg-accent-soft text-xs font-bold text-accent">{n}</span>
      <span className="flex-1">{children}</span>
      {locked && <Lock className="size-4 text-muted-foreground" />}
    </div>
  );
}

function CourseDetail() {
  const c = Route.useLoaderData();
  const sideRows = [
    ...(c.starts ? [{ icon: Calendar, label: "Starts", value: c.starts }] : []),
    { icon: Clock, label: "Duration", value: c.duration },
    { icon: Users, label: "Availability", value: `${c.seats} seats left` },
    { icon: TrendingUp, label: "Level", value: c.level },
  ];
  return (
    <>
      <section className="hero-grid text-brand-dark-foreground">
        <Container className="grid items-center gap-10 py-16 lg:grid-cols-2">
          <div>
            <nav className="flex flex-wrap items-center gap-2 text-sm text-brand-dark-foreground/80">
              <Link to="/">Home</Link><span>›</span><Link to="/academy">Academy</Link><span>›</span><span className="text-accent">{c.title}</span>
            </nav>
            <div className="mt-6 flex gap-2">
              <span className="rounded-md bg-accent px-2 py-0.5 text-xs font-semibold text-accent-foreground">{c.category}</span>
              <span className="rounded-md bg-brand-dark-foreground/10 px-2 py-0.5 text-xs font-semibold">{c.level}</span>
            </div>
            <h1 className="mt-4 text-4xl font-extrabold sm:text-5xl">{c.title}</h1>
            <p className="mt-4 text-lg text-brand-dark-foreground/80">{c.subtitle}</p>
            <div className="mt-6 flex flex-wrap gap-6 text-sm text-brand-dark-foreground/80">
              <span className="flex items-center gap-2"><Clock className="size-4 text-accent" />{c.duration}</span>
              {c.instructor && <span className="flex items-center gap-2"><GraduationCap className="size-4 text-accent" />{c.instructor}</span>}
              <span className="flex items-center gap-2"><Users className="size-4 text-accent" />{c.seats} seats available</span>
            </div>
          </div>
          <img src={c.image} alt={c.title} className="aspect-[16/10] w-full rounded-2xl object-cover shadow-xl" />
        </Container>
      </section>
      <section className="py-16">
        <Container className="grid gap-10 lg:grid-cols-[1fr_380px]">
          <div className="min-w-0">
            <h2 className="text-2xl font-bold">Course Overview</h2>
            <div className="mt-4 space-y-4 leading-relaxed text-muted-foreground">{c.overview.map((p, i) => <p key={i}>{p}</p>)}</div>
            {c.outline.length > 0 && (
              <>
                <h2 className="mt-10 text-2xl font-bold">Course Outline</h2>
                <div className="mt-5 space-y-3">{c.outline.map((o, i) => <NumberedRow key={i} n={i + 1}>{o}</NumberedRow>)}</div>
              </>
            )}
            <h2 className="mt-10 text-2xl font-bold">Course Curriculum</h2>
            <p className="mt-2 text-sm text-muted-foreground">{c.curriculumIntro}</p>
            <div className="mt-5 space-y-3">{c.curriculum.map((o, i) => <NumberedRow key={i} n={i + 1} locked>{o}</NumberedRow>)}</div>
            <div className="mt-5 flex flex-col gap-4 rounded-xl border border-border bg-card p-5 sm:flex-row sm:items-center">
              <BookOpen className="size-5 shrink-0 text-accent" />
              <p className="flex-1 text-sm text-muted-foreground">{c.unlockText}</p>
              <Link to="/academy/$slug/register" params={{ slug: c.slug }} className={`${btn.green} shrink-0 px-4 py-2`}>Enrol to unlock</Link>
            </div>
            {c.requirements.length > 0 && (
              <>
                <h2 className="mt-10 text-2xl font-bold">Requirements</h2>
                <ul className="mt-4 space-y-2.5">{c.requirements.map((r) => <li key={r} className="flex items-center gap-3 text-sm text-muted-foreground"><CheckCircle2 className="size-5 text-accent" />{r}</li>)}</ul>
              </>
            )}
            <h2 className="mt-10 text-2xl font-bold">Assessment & Certification</h2>
            <div className="mt-5 grid gap-4 sm:grid-cols-2">
              {c.assessment.map((a, i) => {
                const Icon = assessIcons[i] ?? FileText;
                return (
                  <div key={a.title} className="rounded-xl border border-border bg-muted/50 p-5">
                    <Icon className="size-5 text-accent" />
                    <h3 className="mt-3 text-sm font-bold">{a.title}</h3>
                    <Prose className="mt-2 text-sm">{a.text}</Prose>
                  </div>
                );
              })}
            </div>
          </div>
          <aside className="h-fit rounded-xl border border-border bg-card p-6 shadow-xs lg:sticky lg:top-28">
            <p className="text-sm text-muted-foreground">Course fee</p>
            <p className="font-heading text-3xl font-bold">{c.fee}</p>
            <div className="mt-5 space-y-4 border-y border-border py-5">
              {sideRows.map((r) => (
                <div key={r.label} className="flex items-start gap-3"><r.icon className="mt-0.5 size-4 text-accent" /><div><p className="text-xs text-muted-foreground">{r.label}</p><p className="text-sm font-semibold">{r.value}</p></div></div>
              ))}
            </div>
            <Link to="/academy/$slug/register" params={{ slug: c.slug }} className={`${btn.green} mt-5 w-full`}>Register Now <ArrowRight className="size-4" /></Link>
            <p className="mt-3 text-center text-xs text-muted-foreground">{c.payNote}</p>
          </aside>
        </Container>
      </section>
    </>
  );
}
