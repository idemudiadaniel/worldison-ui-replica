// Static placeholder data for the portal UI previews. The original portals sit behind
// sign-in and could not be viewed, so everything here is illustrative mock data.
export const student = { name: "Osaze Ehigie", id: "WSA-2026-0142", email: "osaze.e@example.com" };

export const enrolments = [
  { slug: "hse-level-3", title: "HSE Level 3", progress: 68, next: "Module 5 — Risk Assessment Techniques", lessons: 24, done: 16 },
  { slug: "fire-safety", title: "Fire Safety & Prevention", progress: 100, next: "Completed", lessons: 12, done: 12 },
  { slug: "first-aid", title: "First Aid at Work", progress: 25, next: "Module 2 — Primary Survey", lessons: 16, done: 4 },
];

export const schedule = [
  { date: "Mon 7 Dec", time: "10:00", title: "HSE Level 3 — Live class", place: "Benin City Training Hall" },
  { date: "Wed 9 Dec", time: "14:00", title: "First Aid practical session", place: "Online (Zoom)" },
  { date: "Fri 11 Dec", time: "09:00", title: "HSE Level 3 — Module 5 quiz", place: "Online exam" },
];

export const announcements = [
  { title: "December exam timetable published", date: "2 Dec 2026" },
  { title: "Practical sessions moved to Ugbowo campus", date: "28 Nov 2026" },
];

export const syllabus = [
  { module: "Module 1 — Introduction to HSE", lessons: ["What is HSE?", "Legal framework", "Roles & responsibilities"], done: 3 },
  { module: "Module 2 — Hazard Identification", lessons: ["Types of hazards", "Workplace inspections", "Reporting"], done: 3 },
  { module: "Module 3 — Incident Investigation", lessons: ["Root cause analysis", "Investigation reports"], done: 2 },
  { module: "Module 4 — Safety Management Systems", lessons: ["ISO 45001 overview", "Policy & planning", "Audits"], done: 3 },
  { module: "Module 5 — Risk Assessment Techniques", lessons: ["The 5-step approach", "Risk matrices", "Control hierarchy", "Case study"], done: 1 },
];

export const questions = [
  { q: "Which step comes first in a risk assessment?", options: ["Record findings", "Identify the hazards", "Evaluate the risks", "Review the assessment"] },
  { q: "In the hierarchy of controls, which is the most effective?", options: ["PPE", "Administrative controls", "Elimination", "Engineering controls"] },
  { q: "A risk matrix combines likelihood with…", options: ["Cost", "Severity", "Frequency of audits", "Number of workers"] },
  { q: "Which ISO standard covers occupational health & safety?", options: ["ISO 9001", "ISO 14001", "ISO 45001", "ISO 27001"] },
  { q: "Near-miss incidents should be…", options: ["Ignored", "Reported and investigated", "Reported only if costly", "Recorded monthly"] },
];

export const certificates = [
  { id: "WSC-FS-2026-0381", course: "Fire Safety & Prevention", issued: "14 Oct 2026", grade: "Distinction" },
  { id: "WSC-H1-2026-0127", course: "HSE Level 1", issued: "3 Jun 2026", grade: "Merit" },
];

export const instructorCourses = [
  { title: "HSE Level 3", students: 42, completion: 61, rating: 4.8, status: "Active" },
  { title: "HSE Level 2", students: 58, completion: 74, rating: 4.7, status: "Active" },
  { title: "Fire Safety & Prevention", students: 35, completion: 88, rating: 4.9, status: "Active" },
  { title: "Environmental Management", students: 0, completion: 0, rating: 0, status: "Draft" },
];

export const roster = [
  { name: "Osaze Ehigie", course: "HSE Level 3", progress: 68, last: "Today" },
  { name: "Blessing Okoro", course: "HSE Level 3", progress: 82, last: "Yesterday" },
  { name: "Ifeanyi Nwosu", course: "HSE Level 2", progress: 45, last: "3 days ago" },
  { name: "Grace Idahosa", course: "Fire Safety & Prevention", progress: 100, last: "1 week ago" },
  { name: "Tunde Bakare", course: "HSE Level 2", progress: 12, last: "2 weeks ago" },
];

export const submissions = [
  { student: "Blessing Okoro", item: "Module 4 written assignment", course: "HSE Level 3", submitted: "3 Dec 2026", status: "Pending" },
  { student: "Ifeanyi Nwosu", item: "Hazard inspection report", course: "HSE Level 2", submitted: "2 Dec 2026", status: "Pending" },
  { student: "Osaze Ehigie", item: "Module 4 quiz", course: "HSE Level 3", submitted: "1 Dec 2026", status: "Graded" },
  { student: "Grace Idahosa", item: "Final practical", course: "Fire Safety & Prevention", submitted: "28 Nov 2026", status: "Graded" },
];

export type RequestStatus = "New" | "In Progress" | "Fulfilled";
export const serviceRequests: { ref: string; company: string; contact: string; service: string; location: string; urgency: "High" | "Normal" | "Low"; status: RequestStatus; date: string; details: string }[] = [
  { ref: "SR-1048", company: "Edo Breweries Ltd", contact: "Mrs. A. Osagie", service: "Fumigation & Pest Control", location: "Benin City", urgency: "High", status: "New", date: "4 Dec 2026", details: "Quarterly fumigation of 3 warehouses, approx. 4,500 sqm." },
  { ref: "SR-1047", company: "Delta Petro Services", contact: "Engr. K. Ovie", service: "HSE & Safety Services", location: "Warri", urgency: "Normal", status: "In Progress", date: "3 Dec 2026", details: "HSE audit and risk assessment for new tank farm." },
  { ref: "SR-1046", company: "St. Mary's Hospital", contact: "Dr. P. Ekhator", service: "Cleaning Services", location: "Asaba", urgency: "Normal", status: "In Progress", date: "1 Dec 2026", details: "Deep cleaning of theatre and ward block." },
  { ref: "SR-1045", company: "Royal Suites Hotel", contact: "Mr. J. Ighodaro", service: "Security Services", location: "Benin City", urgency: "Low", status: "Fulfilled", date: "27 Nov 2026", details: "Guard deployment for 24/7 coverage." },
  { ref: "SR-1044", company: "Auchi Polytechnic", contact: "Bursary Unit", service: "Training & Consultancy", location: "Auchi", urgency: "Normal", status: "New", date: "26 Nov 2026", details: "Fire warden training for 60 staff." },
  { ref: "SR-1043", company: "Ekpoma Agro Farms", contact: "Mr. S. Aigbe", service: "Environmental Services", location: "Ekpoma", urgency: "High", status: "Fulfilled", date: "20 Nov 2026", details: "Environmental impact baseline study." },
];

export const users = [
  { name: "Osaze Ehigie", email: "osaze.e@example.com", role: "Student", status: "Active", joined: "Jan 2026" },
  { name: "Engr. David Omoruyi", email: "d.omoruyi@example.com", role: "Instructor", status: "Active", joined: "Mar 2024" },
  { name: "Joy Asemota", email: "j.asemota@example.com", role: "Staff", status: "Active", joined: "Aug 2025" },
  { name: "Blessing Okoro", email: "b.okoro@example.com", role: "Student", status: "Active", joined: "Feb 2026" },
  { name: "Samuel Eze", email: "s.eze@example.com", role: "Instructor", status: "Suspended", joined: "Nov 2024" },
  { name: "Admin Account", email: "admin@example.com", role: "Admin", status: "Active", joined: "Jan 2024" },
];

export const enrolmentTrend = [32, 41, 38, 55, 61, 58, 72, 80, 76, 91, 88, 104];
export const activity = [
  "New service request SR-1048 from Edo Breweries Ltd",
  "Blessing Okoro submitted Module 4 assignment",
  "Certificate WSC-FS-2026-0381 issued to Grace Idahosa",
  "Engr. David Omoruyi published HSE Level 3 — Module 5",
  "12 new enrolments in First Aid at Work",
];
