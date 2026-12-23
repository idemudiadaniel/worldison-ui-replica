import { createFileRoute, Link } from "@tanstack/react-router";
import { useState } from "react";
import { ArrowLeft, ArrowRight, BookOpen, CheckCircle2, Clock, GraduationCap, LockKeyhole, UserRound } from "lucide-react";
import { Container, PageHero, Pill, btn } from "@/components/site/ui";
import { useAcademyCourse } from "@/hooks/use-academy-courses";
import { courseFee, courseSummary, learningPath, type AcademyCourse } from "@/lib/academy-api";
import { pageHead } from "@/lib/site";
import { learningService } from "@/lib/portal/learning-service";
import { useAuth } from "@/lib/portal/auth-context";

export const Route = createFileRoute("/academy/$slug/")({
  head: ({ params }) => pageHead(params.slug.replaceAll("-", " "), "Course details, available lessons, and enrollment through Worldison Academy."),
  component: CourseDetail,
});

function CourseDetail() {
  const { slug } = Route.useParams();
  const { course, error, loading, retry } = useAcademyCourse(slug);
  const { user } = useAuth();
  const [enrolling, setEnrolling] = useState(false);
  const [enrollmentError, setEnrollmentError] = useState("");

  if (loading) {
    return <main className="py-24 text-center text-muted-foreground" aria-live="polite">Loading course details…</main>;
  }
  if (error || !course) {
    return (
      <main className="py-24">
        <Container className="max-w-2xl text-center">
          <h1 className="font-heading text-3xl font-bold">Course unavailable</h1>
          <p className="mt-4 text-muted-foreground">{error || "This course could not be found."}</p>
          <button type="button" onClick={retry} className={`${btn.outline} mt-6`}>Try again</button>
          <Link to="/academy" className={`${btn.outline} mt-2`}>Back to Academy</Link>
        </Container>
      </main>
    );
  }

  const enrolled = course.isEnrolled === true;
  const lessons = course.lessons ?? [];
  const firstLessonId = lessons[0]?.id;
  const learningLink = firstLessonId ? learningPath(firstLessonId) : "/student";
  const courseId = course.id;

  async function enrollInCourse() {
    setEnrolling(true);
    setEnrollmentError("");
    try {
      await learningService.enroll(courseId);
      window.location.assign(learningLink);
    } catch (cause) {
      setEnrollmentError(cause instanceof Error ? cause.message : "Enrollment failed. Please try again.");
    } finally {
      setEnrolling(false);
    }
  }

  return <CoursePage course={course} enrolled={enrolled} authenticated={Boolean(user)} learningLink={learningLink} enrolling={enrolling}
    enrollmentError={enrollmentError} onEnroll={enrollInCourse} />;
}

function CoursePage({
  course,
  enrolled,
  authenticated,
  learningLink,
  enrolling,
  enrollmentError,
  onEnroll,
}: {
  course: AcademyCourse;
  enrolled: boolean;
  authenticated: boolean;
  learningLink: string;
  enrolling: boolean;
  enrollmentError: string;
  onEnroll: () => void;
}) {
  const description = courseSummary(course.description);
  const paid = course.type !== "free";
  const lessons = course.lessons ?? [];

  return (
    <>
      <PageHero badge={<Pill icon={GraduationCap} dark>Worldison Academy</Pill>} title={course.title} subtitle={description}>
        <Link to="/academy" className="mt-6 inline-flex items-center gap-2 text-sm text-brand-dark-foreground/80 hover:text-white">
          <ArrowLeft className="size-4" /> All courses
        </Link>
      </PageHero>
      <main className="py-16">
        <Container className="grid gap-10 lg:grid-cols-[minmax(0,1fr)_340px]">
          <div>
            <img src={course.thumbnail_url} alt={course.title} className="mb-8 aspect-video w-full rounded-2xl object-cover" />
            <section aria-labelledby="course-description">
              <h2 id="course-description" className="font-heading text-2xl font-bold">About this course</h2>
              <p className="mt-4 whitespace-pre-line leading-7 text-muted-foreground">{description}</p>
            </section>
            <section className="mt-12" aria-labelledby="course-lessons">
              <h2 id="course-lessons" className="font-heading text-2xl font-bold">Course lessons</h2>
              {lessons.length ? (
                <ol className="mt-5 divide-y divide-border rounded-xl border border-border">
                  {lessons.map((lesson, index) => (
                    <li key={lesson.id} className="flex items-center justify-between gap-4 p-4">
                      <div className="flex min-w-0 items-center gap-3">
                        {enrolled ? <BookOpen className="size-5 shrink-0 text-accent" /> : <LockKeyhole className="size-5 shrink-0 text-muted-foreground" />}
                        <span className="min-w-0"><span className="block text-xs text-muted-foreground">Lesson {index + 1}</span><span className="font-medium">{lesson.title}</span></span>
                      </div>
                      {enrolled && <a className="shrink-0 text-sm font-semibold text-accent" href={learningPath(lesson.id)}>Open</a>}
                    </li>
                  ))}
                </ol>
              ) :               <p className="mt-4 text-muted-foreground">Lesson information will be available after enrollment.</p>}
            </section>
          </div>
          <aside className="h-fit rounded-2xl border border-border bg-card p-6 shadow-sm lg:sticky lg:top-24">
            <h2 className="font-heading text-xl font-bold">Course information</h2>
            <p className="mt-4 text-3xl font-bold">{courseFee(course)}</p>
            {course.instructor_name && <p className="mt-5 flex items-center gap-2 text-sm text-muted-foreground"><UserRound className="size-4" />{course.instructor_name}</p>}
            <p className="mt-3 flex items-center gap-2 text-sm text-muted-foreground"><Clock className="size-4" />{lessons.length} lessons</p>
            <div className="mt-6">
              {enrolled ? (
                <a className={`${btn.green} w-full`} href={learningLink}>Start learning <ArrowRight className="size-4" /></a>
              ) : paid ? (
                <button type="button" disabled className={`${btn.outline} w-full opacity-60`}>Paid checkout unavailable <ArrowRight className="size-4" /></button>
              ) : authenticated ? (
                <button type="button" className={`${btn.green} w-full`} disabled={enrolling} onClick={onEnroll}>
                  {enrolling ? "Enrolling…" : "Enroll for free"} <ArrowRight className="size-4" />
                </button>
              ) : (
                <Link className={`${btn.green} w-full`} to="/login">Log in to enroll <ArrowRight className="size-4" /></Link>
              )}
            </div>
            {enrollmentError && <p className="mt-3 text-sm text-destructive" role="alert">{enrollmentError} <Link className="underline" to="/login">Log in</Link></p>}
            <ul className="mt-6 space-y-3 border-t border-border pt-5 text-sm text-muted-foreground">
              <li className="flex items-center gap-2"><CheckCircle2 className="size-4 text-accent" />Track progress in your LMS account</li>
              <li className="flex items-center gap-2"><CheckCircle2 className="size-4 text-accent" />Certificates remain in your account</li>
            </ul>
          </aside>
        </Container>
      </main>
    </>
  );
}
