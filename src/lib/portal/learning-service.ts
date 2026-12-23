import { portalApiClient } from "@/lib/api-client";

export type LearningCourse = {
  id: number;
  title: string;
  slug: string | null;
  thumbnail_url: string | null;
  instructor_name?: string;
  category?: string | null;
  description?: string | null;
};

export type LearningProgress = {
  completed: number;
  total: number;
  percent: number;
  completed_course: boolean;
};

export type MyLearningItem = {
  id: number;
  course: LearningCourse;
  progress: LearningProgress;
  resume_lesson_id: number | null;
  enrolled_at: string | null;
};

export type LearningLesson = {
  id: number;
  title: string;
  description: string | null;
  content: string | null;
  video_url: string | null;
  lesson_type: "text" | "video" | "mixed";
  duration: string | null;
  attachments: { id: number; file_name: string; file_type: string | null; url: string }[];
  completed: boolean;
};

export type LearningCurriculumItem = {
  id: number | null;
  title: string;
  description: string | null;
  order_no: number;
  lessons: { id: number; title: string; duration: string | null; lesson_type: string; completed: boolean }[];
};

export type LearningCourseState = {
  course: LearningCourse;
  curriculum: LearningCurriculumItem[];
  resume_lesson_id: number | null;
  progress: LearningProgress;
};

export type LearningLessonState = {
  lesson: LearningLesson;
  course: { id: number; title: string };
  previous_lesson_id: number | null;
  next_lesson_id: number | null;
  progress: LearningProgress;
  curriculum: LearningCurriculumItem[];
};

export const learningService = {
  enroll(courseId: number) {
    return portalApiClient.post<{ id: number; course_id: number; status: string; enrolled_at: string | null }>("/enrollments", { course_id: courseId });
  },
  myLearning() {
    return portalApiClient.get<MyLearningItem[]>("/me/enrollments");
  },
  course(courseId: number) {
    return portalApiClient.get<LearningCourseState>(`/learning/courses/${courseId}`);
  },
  lesson(lessonId: number) {
    return portalApiClient.get<LearningLessonState>(`/learning/lessons/${lessonId}`);
  },
  completeLesson(lessonId: number) {
    return portalApiClient.post<{ lesson_id: number; course_id: number; completed: boolean; progress: LearningProgress }>(`/learning/lessons/${lessonId}/complete`);
  },
};
