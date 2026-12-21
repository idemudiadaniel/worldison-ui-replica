import { useEffect, useState } from "react";
import { fetchAcademyCourse, fetchPublishedCourses, type AcademyCourse } from "@/lib/academy-api";

export function usePublishedCourses() {
  const [courses, setCourses] = useState<AcademyCourse[]>([]);
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(true);
  const [attempt, setAttempt] = useState(0);

  useEffect(() => {
    const controller = new AbortController();
    setLoading(true);
    setError(null);
    fetchPublishedCourses(controller.signal)
      .then(setCourses)
      .catch((cause: unknown) => {
        if (!controller.signal.aborted) {
          setError(cause instanceof Error ? cause.message : "Unable to load courses.");
        }
      })
      .finally(() => {
        if (!controller.signal.aborted) setLoading(false);
      });

    return () => controller.abort();
  }, [attempt]);

  return { courses, error, loading, retry: () => setAttempt((value) => value + 1) };
}

export function useAcademyCourse(slugOrId: string) {
  const [course, setCourse] = useState<AcademyCourse | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(true);
  const [attempt, setAttempt] = useState(0);

  useEffect(() => {
    const controller = new AbortController();
    setCourse(null);
    setError(null);
    setLoading(true);
    fetchAcademyCourse(slugOrId, controller.signal)
      .then(setCourse)
      .catch((cause: unknown) => {
        if (!controller.signal.aborted) {
          setError(cause instanceof Error ? cause.message : "Unable to load this course.");
        }
      })
      .finally(() => {
        if (!controller.signal.aborted) setLoading(false);
      });

    return () => controller.abort();
  }, [slugOrId, attempt]);

  return { course, error, loading, retry: () => setAttempt((value) => value + 1) };
}
