import { createFileRoute } from "@tanstack/react-router";
import { useState } from "react";
import {
  Award, CheckCircle2, ClipboardCheck, Clock, FileText, GraduationCap, Info, MapPin, MonitorPlay, QrCode, RefreshCw, Users, UserRound,
} from "lucide-react";
import { CourseCard } from "@/components/site/cards";
import { FilterPills } from "@/components/site/FilterPills";
import { Container, FeatureCard, IconTile, PageHero, Pill, SectionHeading } from "@/components/site/ui";
import { pageHead } from "@/lib/site";
import { cn } from "@/lib/utils";
import { usePublishedCourses } from "@/hooks/use-academy-courses";

export const Route = createFileRoute("/academy/")({
  head: () => pageHead("Worldison Academy", "Browse our catalogue of HSE, safety, and professional development courses. Register online, pay securely, and earn a verifiable digital certificate."),
  component: Academy,
});

const methods = [
  { icon: GraduationCap, title: "Classroom Training", text: "Instructor-led sessions at our Port Harcourt training centre, equipped with modern AV facilities and dedicated practical areas." },
  { icon: ClipboardCheck, title: "Practical Exercises", text: "Hands-on simulations and real-world scenario practice. Participants demonstrate competence on actual equipment and PPE." },
  { icon: MapPin, title: "On-Site Training", text: "We bring the training to your facility for corporate groups of 10+ participants, tailored to your operational environment." },
  { icon: MonitorPlay, title: "Blended Learning", text: "Online theory modules combined with in-person practical assessments — ideal for busy professionals and remote teams." },
];
const exams = [
  { icon: FileText, title: "Written Examination", sub: "60% of total score", text: "Multiple-choice and short-answer questions covering all course modules. Conducted on the final day of training under supervised conditions." },
  { icon: ClipboardCheck, title: "Practical Assessment", sub: "30% of total score", text: "Participants demonstrate learned skills through real-world scenarios — equipment use, hazard identification, emergency response drills, and procedure execution." },
  { icon: UserRound, title: "Oral Review", sub: "10% of total score", text: "Instructor-led discussion to verify depth of understanding. Participants explain key concepts and justify their decisions in simulated scenarios." },
  { icon: Clock, title: "Results & Feedback", sub: "Within 48 hours", text: "Results are released within 48 hours of the examination. Each participant receives detailed feedback on strengths and areas for improvement." },
];
const grades = [
  { name: "Distinction", range: "85% and above", cls: "border-accent/40 bg-success-soft text-accent" },
  { name: "Merit", range: "75% – 84%", cls: "border-border bg-muted text-foreground" },
  { name: "Pass", range: "70% – 74%", cls: "border-border bg-muted text-foreground" },
  { name: "Fail", range: "Below 70%", cls: "border-destructive/30 bg-danger-soft text-destructive" },
];
const retake = [
  ["One free retake", "If you do not pass, you may retake the exam once within 30 days at no additional cost."],
  ["Additional retakes", "Further retakes are charged at 50% of the course fee per attempt."],
  ["Full re-training", "After two failed attempts, participants must attend the full training course again before re-sitting the exam."],
];
const certs = [
  { icon: Award, title: "Digital Certificate", text: "Issued within 5 working days of passing. Includes your name, course title, grade, issue date, and a unique certificate number." },
  { icon: CheckCircle2, title: "QR Code Verification", text: "Every certificate carries a QR code and verification number. Employers and regulators can verify authenticity instantly at worldison.com/verify-certificate." },
  { icon: Clock, title: "Validity Period", text: "Certificates are valid for 2–3 years depending on the course. The expiry date is printed on each certificate." },
  { icon: RefreshCw, title: "Renewal & Retakes", text: "Renewal requires a refresher course and assessment. One free retake within 30 days of a failed exam; additional retakes at 50% of the course fee." },
];
const steps = [
  ["Register Online", "Browse courses, fill in your details, and complete your registration in minutes."],
  ["Pay Securely", "Secure online payment via Stripe. Your spot is confirmed instantly."],
  ["Get Certified", "Complete your training and receive a verifiable digital certificate with QR code."],
];

function Academy() {
  const [cat, setCat] = useState("All");
  const { courses, error, loading, retry } = usePublishedCourses();
  const categories = ["All", ...new Set(courses.map((course) => course.category_name).filter((value): value is string => Boolean(value)))];
  const list = courses.filter((course) => cat === "All" || course.category_name === cat);
  return (
    <>
      <PageHero badge={<Pill icon={GraduationCap} dark>Worldison Academy</Pill>} title="Professional training that builds real careers"
        subtitle="Browse our catalogue of HSE, safety, and professional development courses. Register online, pay securely, and earn a verifiable digital certificate.">
        <div className="mt-6 flex flex-wrap gap-6 text-sm text-brand-dark-foreground/80">
          <span className="flex items-center gap-2"><Users className="size-4 text-accent" />1,200+ professionals trained</span>
          <span className="flex items-center gap-2"><Award className="size-4 text-accent" />Verifiable certificates</span>
          <span className="flex items-center gap-2"><QrCode className="size-4 text-accent" />QR-code verification</span>
        </div>
      </PageHero>

      <section className="py-16">
        <Container>
          <div className="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <FilterPills options={categories} value={cat} onChange={setCat} />
          </div>
          {loading ? <p className="mt-16 text-center text-muted-foreground">Loading courses…</p> : null}
          {error ? <div className="mt-12 text-center" role="alert"><p className="text-destructive">Unable to load courses: {error}</p><button type="button" onClick={retry} className="mt-4 rounded-md border border-border px-4 py-2 text-sm font-medium">Try again</button></div> : null}
          {!loading && !error && list.length === 0 ? <p className="mt-16 text-center text-muted-foreground">{courses.length === 0 ? "No courses are available right now." : "No courses match this category."}</p> : null}
          {!loading && !error && list.length > 0 ? (
            <div className="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">{list.map((c) => <CourseCard key={c.id} c={c} clamp />)}</div>
          ) : null}
        </Container>
      </section>

      <section className="bg-muted/60 py-24">
        <Container>
          <SectionHeading eyebrow={<Pill icon={GraduationCap}>Training Methodology</Pill>} title="How our training works"
            text="Every Worldison Academy course combines theory, practical exercises, and real-world application to ensure participants leave with job-ready competence — not just a certificate." />
          <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">{methods.map((m) => <FeatureCard key={m.title} {...m} />)}</div>
        </Container>
      </section>

      <section className="py-24">
        <Container className="max-w-4xl">
          <SectionHeading eyebrow={<Pill icon={ClipboardCheck}>Examinations</Pill>} title="The examination process"
            text={<>Every course concludes with a structured assessment combining written, practical, and oral components. The minimum pass mark is <strong className="text-foreground">70%</strong>.</>} />
          <div className="mt-12 space-y-4">
            {exams.map((e, i) => (
              <div key={e.title} className="grid items-center gap-4 rounded-xl border border-border bg-card p-5 shadow-xs sm:grid-cols-[48px_220px_1fr]">
                <span className="flex size-12 items-center justify-center rounded-lg bg-accent font-heading text-lg font-bold text-accent-foreground">{i + 1}</span>
                <div>
                  <h3 className="flex items-center gap-2 font-bold"><e.icon className="size-4 text-accent" />{e.title}</h3>
                  <p className="text-xs font-semibold text-accent">{e.sub}</p>
                </div>
                <p className="text-sm text-muted-foreground">{e.text}</p>
              </div>
            ))}
          </div>
        </Container>
      </section>

      <section className="bg-muted/60 py-24">
        <Container className="grid gap-10 lg:grid-cols-2">
          <div>
            <Pill icon={FileText}>Grading</Pill>
            <h2 className="mt-4 text-3xl font-bold">Assessment & grading</h2>
            <p className="mt-4 text-muted-foreground">Scores from the written, practical, and oral components are combined into a final percentage. Your grade appears on your certificate and is verifiable online.</p>
            <div className="mt-6 space-y-3">
              {grades.map((g) => (
                <div key={g.name} className={cn("flex items-center justify-between rounded-lg border px-4 py-3.5", g.cls)}>
                  <span className="font-semibold">{g.name}</span><span className="text-sm">{g.range}</span>
                </div>
              ))}
            </div>
          </div>
          <div className="h-fit rounded-xl border border-border bg-card p-6 shadow-xs">
            <h3 className="flex items-center gap-2 font-bold"><Info className="size-5 text-accent" />Exam retake policy</h3>
            <ul className="mt-5 space-y-4">
              {retake.map(([t, d]) => (
                <li key={t} className="flex gap-3"><CheckCircle2 className="mt-0.5 size-5 shrink-0 text-accent" /><div><p className="text-sm font-semibold">{t}</p><p className="text-sm text-muted-foreground">{d}</p></div></li>
              ))}
            </ul>
          </div>
        </Container>
      </section>

      <section className="bg-brand-dark py-24 text-brand-dark-foreground">
        <Container>
          <div className="mx-auto max-w-2xl text-center">
            <Pill icon={Award} dark>Certification</Pill>
            <h2 className="mt-4 text-4xl font-bold">Certification & renewal</h2>
            <p className="mt-4 text-lg text-brand-dark-foreground/80">Upon passing, you receive a digitally verifiable certificate recognised by employers and regulators across Nigeria.</p>
          </div>
          <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {certs.map((c) => (
              <div key={c.title} className="rounded-xl border border-brand-dark-border bg-brand-dark-foreground/5 p-6">
                <IconTile icon={c.icon} solid />
                <h3 className="mt-5 font-bold">{c.title}</h3>
                <p className="mt-2 text-sm leading-relaxed text-brand-dark-foreground/70">{c.text}</p>
              </div>
            ))}
          </div>
        </Container>
      </section>

      <section className="py-20">
        <Container className="grid gap-8 md:grid-cols-3">
          {steps.map(([t, d], i) => (
            <div key={t} className="text-center">
              <span className="mx-auto flex size-12 items-center justify-center rounded-full bg-accent font-heading text-lg font-bold text-accent-foreground">{i + 1}</span>
              <h3 className="mt-4 font-bold">{t}</h3>
              <p className="mt-2 text-sm text-muted-foreground">{d}</p>
            </div>
          ))}
        </Container>
      </section>
    </>
  );
}
