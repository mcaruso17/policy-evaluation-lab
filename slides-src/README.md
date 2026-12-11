# Slide sources kept in the repository

Most lecture sources live in the Overleaf project (synced to Dropbox). Sources
written outside Overleaf are kept here. They use the course preamble
(`preamble-pel.tex` and `pel-bear.tex` from the Overleaf project): copy the
`.tex` file next to them to compile.

- `lecture-budget-cycle.tex`: special session of 23 October 2026, "Where does
  evidence enter the budget?". Student slides: `pdflatex lecture-budget-cycle.tex`.
  Notes edition: `pdflatex -jobname=lecture-budget-cycle-notes "\def\pelShowNotes{}\input{lecture-budget-cycle.tex}"`.
  Sources: `materials/readings/special-session-budget/`.
- `lecture-06-did.tex`: Lecture 6, difference-in-differences (week 4, Oct 2026
  restructuring). Built from Overleaf "lecture 7.tex" and "lecture 8.tex" (the
  Migali DiD decks). Figures in `figures/lecture-06d/`; copy that folder next
  to the preamble too. Number sources are listed in the file header.
  Student slides: `pdflatex lecture-06-did.tex`.
- `lecture-07-iv-rdd.tex`: Lecture 7, instrumental variables, regression
  discontinuity and synthetic control (week 4). IV part from Overleaf "lecture 9.tex" (Migali IV
  deck); RDD and synthetic control parts new. Figures in `figures/lecture-07ivrd/`. Number sources in
  the file header. Student slides: `pdflatex lecture-07-iv-rdd.tex`.
- `lecture-08-macro-toolkit.tex`: Lecture 8 (Monday 16 November 2026, start of
  Part II), the macro toolkit from GDP to IS-LM. Built from Blanchard,
  *Macroeconomics*, 7th ed. (Pearson, 2017), chapters 2 to 5 and section 9-1:
  notation and structure follow the book; wording, examples and diagrams
  (TikZ) are our own. The book is copyrighted: do not add the PDF or its
  figures here. Sections checked are listed in the file header.
  Student slides: `pdflatex lecture-08-macro-toolkit.tex`.
- `lecture-09-eu-governance-ecb.tex`: Lecture 9 (Thursday 19 November 2026),
  the new EU economic governance and the ECB. Slides on the 2024 rules and
  Italy reuse the special-session material (checked in
  `materials/readings/special-session-budget/CLAIMS-CHECK.md`); new facts are
  checked against the files listed in the header: Council ST 14668/26 (Italy's
  national escape clause), ECB decisions of 10 Sept and 29 Oct 2026, ECB
  strategy statement 2025, EFB reports. Web snapshots (ECB key rates, ECB press
  releases, MEF press release, EFB publication page) in `sources/lecture-09/`.
  Section "whatever it takes" on the ECB's unconventional tools; photo credit
  in `figures/lecture-09/CREDITS.md` (copy `figures/lecture-09/` next to the
  preamble to compile).
  Student slides: `pdflatex lecture-09-eu-governance-ecb.tex`.
- `lecture-10-fiscal-policy.tex`: Lecture 10 (Monday 23 November 2026),
  fiscal policy, deficits and debt. Built only from Blanchard, *Macroeconomics*,
  7th ed., chapter 22 and section 16-3 (pages and numbers listed in the file
  header); own wording and worked examples.
- `lecture-11-policy-restraints.tex`: Lecture 11 (Thursday 26 November 2026),
  should policy makers be restrained? Built only from Blanchard,
  *Macroeconomics*, 7th ed., chapter 21 and section 23-2, with graphs redrawn
  in TikZ (numbers and caveats listed in the file header);
  links to Lecture 9 use facts checked there.
- `lecture-12-open-economy.tex`: Lecture 12 (Monday 30 November 2026), trade
  in the macro model. Built from Blanchard, *Macroeconomics*, 7th ed., section
  17-1 and chapter 18; the slide on tariffs is our application of his model
  (marked on the slide).
- `lecture-13-tariffs.tex`: Lecture 13 (Thursday 3 December 2026), trade
  policy: tariffs, subsidies and quotas (what, why, expected and real
  effects), the GATT and the WTO, the EU. Built entirely from Krugman,
  Obstfeld and Melitz, *International Economics: Theory and Policy*, 9th ed.,
  2012, chapters 9 and 10 (not stored here); the three diagrams are our
  redrawings of Figures 9-9/9-10, 9-11 and 9-13. Checked numbers are listed
  in the header of the .tex file. Photos: `figures/lecture-13/CREDITS.md`.
  Final section on US export controls on Nvidia chips from official US
  sources (DOJ, BIS, Proclamation 11002), listed in the .tex header.
- `lab-07-tariff.tex`: Lab 7 (Friday 4 December 2026), group case study on a
  tariff on imported Peroni beer, discussed without formulas with the tools
  of Lecture 13 (Krugman, Obstfeld and Melitz, 9th ed., chapters 9 and 10).
  Country A and the proposal are invented. Students: `pdflatex lab-07-tariff.tex`;
  with the review: `pdflatex -jobname=lab-07-tariff-full "\def\pelReview{}\input{lab-07-tariff.tex}"`
  (published as `pel-lab-07-tariff-review.pdf`, released at 18:15).
- `lab-06-political-cycle.tex`: Lab 6 (Friday 27 November 2026), group case
  study on the political business cycle in Country A, adapted from Blanchard,
  *Macroeconomics*, 7th ed., chapter 21, problem 2; question (d) from section
  21-2. Country A, u_n = 7% and the worked four-year paths are our
  illustration (stated on the slides). Students: `pdflatex lab-06-political-cycle.tex`;
  with the review: `pdflatex -jobname=lab-06-political-cycle-full "\def\pelReview{}\input{lab-06-political-cycle.tex}"`
  (published as `pel-lab-06-political-cycle-review.pdf`, released at 18:15).
- `lab-05-oil-shock.tex`: Lab 5 (Friday 20 November 2026), group case study in
  the format of Labs 2-4 (case text, Table 1, exam-style questions), with the
  review section at the end. Country A and all numbers are invented (stated on
  the slides); the review is the lecturer's own conclusions (expected
  effects, government, central bank), kept deliberately simple.
  Students (case only): `pdflatex lab-05-oil-shock.tex`.
  With the review: `pdflatex -jobname=lab-05-oil-shock-full "\def\pelReview{}\input{lab-05-oil-shock.tex}"`
  (published as `pel-lab-05-oil-shock-review.pdf`, released at 18:15).
- `lab-02-carta-docente.tex`: Lab 2 (Monday 2 November 2026), group case study
  on the Carta del docente (question 2 of the MEF written exam, 31 March 2025;
  data constructed for the exercise). The photos in `figures/lab-02/` are not
  kept in the repository.
- `lab-03-borse-dsu.tex` and `lab-04-parco-agrisolare.tex`: Labs 3 and 4
  (5 and 6 November 2026), case studies from the two envelopes not drawn at
  the same MEF exam (code STAT, envelopes 2 and 1), published by the MEF on
  4 June 2025. Lab 4 is released on the site at 17:00 on 6 November.
- Lab 4 opens with five slides on Italy's PNRR, written only from the Council
  document ST 12357/26 ADD 1 (20 August 2026), the Annex to the decision on
  Italy's recovery and resilience plan (`Annex_CONSIL_ST_12357_2026_ADD_1_IT_TXT.pdf`
  in the repository root; page references in the .tex header). The earlier
  version with NextGenerationEU slides from next-generation-eu.europa.eu is in
  git history (commit e848c23); page snapshots in `sources/`.
- `lecture-14-environment.tex`: Lecture 14 (Monday 7 December 2026),
  environmental policy. From Krugman, Obstfeld and Melitz, 9th ed., 2012,
  chapter 12 ("Globalization and the environment"), Box 3 of the IMF
  Independent Evaluation Office report "The IMF and Climate Change" (2026;
  "Not for Redistribution": cited and linked, not stored here), and, for the
  EU ETS part, official European Commission pages and COM(2026) 596. The
  externality graph is our illustration; the Kuznets curve is our redrawing
  of KOM Figure 12-3. Checked facts are listed in the .tex header.
- `lecture-15-climate-agreements.tex`: Lecture 15 (Thursday 10 December 2026),
  climate cooperation from Kyoto to the European Green Deal. Adapted from our
  Sapienza lectures (October 2025) and updated with UN treaty records and
  official European Commission pages; charts from Our World in Data (Jones et
  al. 2024 data, CC BY). Checked facts and corrections are listed in the .tex
  header.
- `lab-08-air-pollution.tex`: Lab 8 (Friday 11 December 2026), group case
  study on local air pollution and the trilemma (a charge, a ban or a
  subsidy in an invented city, Ardena), discussed with the tools of Lectures
  11, 13 and 14 and Part I. Students: `pdflatex lab-08-air-pollution.tex`;
  with the review: `pdflatex -jobname=lab-08-air-pollution-full "\def\pelReview{}\input{lab-08-air-pollution.tex}"`
  (published as `pel-lab-08-air-pollution-review.pdf`, released at 18:15).
