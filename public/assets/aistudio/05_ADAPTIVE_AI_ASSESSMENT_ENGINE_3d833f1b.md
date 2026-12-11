# 05 — Adaptive AI Assessment Engine & Matching Algorithm

## 1. Core Experience: Step-by-Step Adaptive Wizard (Option A)
- **Length:** 8 to 10 sequential questions (default `target_questions_count = 9`).
- **UI Flow:** One question per screen, smooth Alpine.js transitions, visible **Progress Bar** (`Step 3 of 9 — 33%`), category pill badge (e.g., *Career Clarity*, *Budget Reality*, *Campus Environment*), and an "AI is personalizing your next question..." subtle loading state between steps.
- **Persistence:** Every generated question and submitted answer is saved immediately to `assessment_questions`, allowing a student to pause and resume an `in_progress` session from their dashboard.

---

## 2. Adaptive Question Blueprint (9-Step Progression)
The AI receives the student's `StudentProfile` + all prior Q&A pairs in the session and must adaptively probe across these dimensions:
1. **Step 1 (`academic_strengths`):** Deepen understanding of favorite subjects vs. exam scores.
2. **Step 2 (`career_aspiration`):** Short-term placement vs. higher studies / entrepreneurship / civil services.
3. **Step 3 (`learning_style`):** Practical labs & projects vs. theoretical research vs. industry internships.
4. **Step 4 (`budget_tradeoff`):** Sensitivity to loans, ROI expectations, hostel vs. day-scholar preference.
5. **Step 5 (`location_mobility`):** Willingness to relocate outside home state, metro vs. peaceful tier-2 city.
6. **Step 6 (`campus_culture`):** Strict academic rigor vs. balanced clubs/hackathons/student autonomy.
7. **Step 7 (`institution_preference`):** Government prestige vs. modern private infrastructure vs. autonomous flexibility.
8. **Step 8 (`risk_and_backup`):** Backup stream openness and entrance exam rank flexibility.
9. **Step 9 (`final_priority`):** Trade-off question forcing a clear #1 priority (e.g., lowest fees vs. highest placement vs. closest to home) tailored directly to contradictions or patterns spotted in steps 1–8.

---

## 3. Strict OpenAI Structured JSON Schemas

### A. Next Question Generation Schema (`generateNextQuestion`)
System Prompt instruction:
> *"You are EduVerity's unbiased Indian Higher Education Counselor. Never promote any specific brand or paid college. Based on the student's profile and previous Q&A history, generate the single most insightful next diagnostic question for Step {current_step} of {total_steps}. Return ONLY valid JSON matching the schema."*

Expected JSON Response:
```json
{
  "category": "budget_tradeoff",
  "category_label": "Budget & ROI Priority",
  "question_text": "You mentioned targeting Computer Science with an annual budget around ₹2.5L. If a government-aided college offers lower fees (₹90k/yr) with older labs, while a private university costs ₹3L/yr with stronger coding clubs, which aligns better with your situation?",
  "question_type": "single_choice",
  "options": [
    { "id": "A", "label": "Minimize fees & avoid loans; I can self-learn practical skills online." },
    { "id": "B", "label": "Stretch budget slightly if placement ROI and labs are verified." },
    { "id": "C", "label": "Strictly stay under ₹2L/yr even if it means a smaller city." },
    { "id": "D", "label": "Open to an education loan only for top-tier placement records." }
  ],
  "ai_rationale": "Clarifies whether the student prioritizes low debt over modern campus infrastructure."
}
```
- **Validation & Fallback:** Validate the decoded JSON array before saving (`question_text` non-empty, `options` array has 3–5 items for `single_choice`/`multi_choice`). If the API call fails or returns malformed JSON after 1 retry, fall back cleanly to a curated bank of high-quality Indian college diagnostic questions for that step so the student is never blocked.

### B. Final Diagnostic Summary Schema (`generateDiagnosticSummary`)
Called once Step 9 is answered. Receives the student's profile + full 9-question transcript + the top candidate colleges pre-filtered by `CollegeMatchingService`.

Expected JSON Response:
```json
{
  "student_archetype": "Pragmatic Tech Builder",
  "executive_summary": "A concise 3-sentence unbiased assessment of the student's strengths, constraints, and ideal college environment.",
  "key_strengths": ["Strong quantitative aptitude", "Self-directed learner", "Clear ROI focus"],
  "recommended_streams": ["Computer Science & Engineering", "Information Technology", "Data Science"],
  "ideal_campus_traits": ["Strong coding/placement cell", "Affordable tuition under ₹2.5L/yr", "Autonomous updated syllabus"],
  "watch_out_flags": ["Avoid private colleges with high hidden hostel fees", "Verify actual median package vs. highest package claims"],
  "career_pathways": ["Software Engineer", "Full-Stack Developer", "Data Analyst"],
  "college_explanations": [
    {
      "college_id": 12,
      "ai_personality_fit": 92,
      "explanation": "Strong alignment with your ₹2.5L budget and preference for autonomous practical curriculum; located 14 km from Bengaluru hub."
    }
  ]
}
```

---

## 4. Multi-Variable College Matching Algorithm (`CollegeMatchingService`)
Runs immediately upon completing the final question to rank active local colleges:

1. **Pre-Filter Query (SQL):**
   - `is_active = true`
   - Filter by matching `streams` (if student specified stream) OR fallback to broad candidates if < 5 matches exist.
   - Prefer colleges within `preferred_states` (or include nearby states if results are sparse).
2. **Weighted Scoring Formula (0 – 100):**
   - **Budget Fit (30%):**
     - `100` if `annual_tuition_min_inr <= student.annual_budget_max_inr`.
     - Scaled penalty if slightly above budget (up to +25%); `20` if far over budget; `70` (neutral) if college fee data is not yet enriched.
   - **Stream & Academic Fit (25%):**
     - Exact stream match = `100`, related stream = `75`, general = `40`.
   - **Location & GeoTag Fit (20%):**
     - State in `preferred_states` = `100`.
     - If both student (`home_latitude`, `home_longitude`) and college (`latitude`, `longitude`) exist, compute exact **Haversine Distance (km)** and store in `assessment_recommendations.distance_km`.
   - **AI Diagnostic Fit (25%):**
     - Derived from `ai_personality_fit` returned by OpenAI in the final summary pass (default `75` if omitted).
3. **Top Results:** Persist top **8–10** ranked colleges into `assessment_recommendations` with full `score_breakdown`, `distance_km`, and `ai_match_explanation`.
