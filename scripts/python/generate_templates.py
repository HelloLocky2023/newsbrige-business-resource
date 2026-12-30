#!/usr/bin/env python3
"""Generate the original Newsbrige downloadable business templates.

All files are created from scratch — no third-party template is copied.
Outputs go to storage/app/public/templates/ and content/templates/manifest.json.

Usage: python3 scripts/python/generate_templates.py
"""
import csv
import json
import pathlib

ROOT = pathlib.Path(__file__).resolve().parents[2]
OUT = ROOT / "storage" / "app" / "public" / "templates"
OUT.mkdir(parents=True, exist_ok=True)

from docx import Document
from docx.shared import Pt, Inches, RGBColor
from openpyxl import Workbook
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
from openpyxl.utils import get_column_letter
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import mm
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle
from reportlab.lib import colors

NAVY = "0D2137"
TEAL = "0F766E"
LIGHT = "E6F4F1"

# ---------------------------------------------------------------- DOCX helpers
def docx_setup(doc):
    sec = doc.sections[0]
    sec.top_margin = Inches(0.8); sec.bottom_margin = Inches(0.8)
    sec.left_margin = Inches(0.9); sec.right_margin = Inches(0.9)
    normal = doc.styles["Normal"]
    normal.font.name = "Calibri"; normal.font.size = Pt(10.5)
    normal.paragraph_format.space_after = Pt(6)
    for name, size in [("Title", 22), ("Heading 1", 15), ("Heading 2", 12)]:
        st = doc.styles[name]
        st.font.name = "Calibri"; st.font.size = Pt(size)
        st.font.color.rgb = RGBColor.from_string(NAVY)

def docx_head(doc, title, subtitle):
    p = doc.add_paragraph(style="Title"); p.add_run(title).bold = True
    p = doc.add_paragraph(); r = p.add_run(subtitle); r.italic = True; r.font.size = Pt(10)
    p = doc.add_paragraph()
    r = p.add_run("Newsbrige — Practical Resources to Start, Run and Grow Your Business.")
    r.font.size = Pt(9); r.font.color.rgb = RGBColor.from_string(TEAL)
    doc.add_paragraph("Fill in the shaded prompts. Delete any section that does not apply to your business. "
                      "These prompts are a working aid, not legal, tax or accounting advice.")

def docx_table(doc, headers, rows, widths=None):
    t = doc.add_table(rows=1, cols=len(headers))
    t.style = "Light Grid Accent 1"
    for i, h in enumerate(headers):
        cell = t.rows[0].cells[i]; cell.text = h
        for p in cell.paragraphs:
            for r in p.runs: r.bold = True; r.font.size = Pt(9.5)
    for row in rows:
        cells = t.add_row().cells
        for i, v in enumerate(row):
            cells[i].text = str(v)
            for p in cells[i].paragraphs:
                for r in p.runs: r.font.size = Pt(9.5)
    if widths:
        for row in t.rows:
            for i, w in enumerate(widths): row.cells[i].width = Inches(w)
    doc.add_paragraph()
    return t

# ---------------------------------------------------------------- XLSX helpers
def xl_head(ws, title, subtitle, cols):
    ws.merge_cells(start_row=1, start_column=1, end_row=1, end_column=cols)
    c = ws.cell(1, 1, title); c.font = Font(bold=True, size=15, color="FFFFFF")
    c.fill = PatternFill("solid", fgColor=NAVY); c.alignment = Alignment(vertical="center")
    ws.row_dimensions[1].height = 30
    ws.merge_cells(start_row=2, start_column=1, end_row=2, end_column=cols)
    c = ws.cell(2, 2 - 1, subtitle); c.font = Font(italic=True, size=10, color="33445C")
    ws.row_dimensions[2].height = 20
    ws.freeze_panes = "A5"

def xl_table_header(ws, row, headers):
    for i, h in enumerate(headers, 1):
        c = ws.cell(row, i, h)
        c.font = Font(bold=True, color="FFFFFF", size=10)
        c.fill = PatternFill("solid", fgColor=TEAL)
        c.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
        c.border = Border(bottom=Side(style="thin", color="0B5C56"))
    ws.row_dimensions[row].height = 24

def xl_widths(ws, widths):
    for i, w in enumerate(widths, 1): ws.column_dimensions[get_column_letter(i)].width = w

# ================================================================ 1. Business plan DOCX
doc = Document(); docx_setup(doc)
docx_head(doc, "Business Plan Template", "One-page working plan — review monthly, not once")
doc.add_heading("1. Customer and problem", level=1)
doc.add_paragraph("Who exactly buys from you, in what situation, and what recurring problem do they have? "
                  "Write the words they use, not your internal terminology.")
docx_table(doc, ["Prompt", "Your answer"], [
    ("Specific customer / role", ""), ("Situation or trigger", ""),
    ("Recurring problem", ""), ("Current workaround", ""),
    ("Evidence (interviews, observations)", ""),
])
doc.add_heading("2. Offer and scope", level=1)
docx_table(doc, ["Item", "Your answer"], [
    ("What you deliver", ""), ("What is explicitly out of scope", ""),
    ("Delivery time", ""), ("Price and payment terms", ""), ("Refund / change policy", ""),
])
doc.add_heading("3. Acquisition", level=1)
docx_table(doc, ["Channel", "Weekly effort", "Cost", "Expected first result"], [("", "", "", ""), ("", "", "", "")])
doc.add_heading("4. Numbers (use ranges, label assumptions)", level=1)
docx_table(doc, ["Input", "Conservative", "Base", "Optimistic", "Source / assumption"], [
    ("Price per sale", "", "", "", ""), ("Sales per month (month 3)", "", "", "", ""),
    ("Variable cost per sale", "", "", "", ""), ("Fixed costs per month", "", "", "", ""),
    ("Contribution per sale", "", "", "", ""), ("Lowest cash balance", "", "", "", ""),
])
doc.add_heading("5. 90-day milestones", level=1)
docx_table(doc, ["Milestone", "Due date", "How you will check it"], [("", "", ""), ("", "", ""), ("", "", "")])
doc.add_heading("6. Risks and early warnings", level=1)
docx_table(doc, ["Risk", "Early warning", "Pre-agreed response"], [("", "", ""), ("", "", "")])
doc.add_heading("7. Assumptions to test", level=1)
docx_table(doc, ["Assumption", "Confidence", "How to test", "Test by"], [("", "", "", ""), ("", "", "", "")])
doc.add_paragraph()
p = doc.add_paragraph(); r = p.add_run("Review rhythm: 45 minutes each month — replace estimates with actuals, "
    "mark assumptions confirmed or disproven, and rewrite the next 90-day milestones.")
r.italic = True; r.font.size = Pt(9)
doc.save(OUT / "business-plan-template.docx")

# ================================================================ 2. Startup budget XLSX
wb = Workbook(); ws = wb.active; ws.title = "Startup Budget"
xl_head(ws, "Startup Budget Template", "One-time costs before launch + first three months of fixed costs. Enter your own figures in column D.", 6)
xl_widths(ws, [34, 14, 16, 16, 16, 42])
ws["A4"] = "Category"; ws["B4"] = "Item"; ws["C4"] = "Notes"
ws["C4"] = "Conservative"; ws["D4"] = "Base"; ws["E4"] = "Optimistic"; ws["F4"] = "Source / assumption"
xl_table_header(ws, 4, ["Category", "Item", "Conservative", "Base", "Optimistic", "Source / assumption"])
items = [
    ("Legal & admin", "Registration / filing"), ("Legal & admin", "Professional advice"),
    ("Equipment", "Computer / devices"), ("Equipment", "Other equipment"),
    ("Software", "Subscriptions (3 months)"), ("Software", "Domain & hosting"),
    ("Premises", "Deposit / setup"), ("Premises", "First 3 months"),
    ("Marketing", "Brand & site"), ("Marketing", "Launch outreach"),
    ("Inventory / materials", "Initial stock"), ("Operations", "Insurance (3 months)"),
    ("Operations", "Contractor / freelance"), ("People", "Owner draw (3 months)"),
    ("Buffer", "Contingency (see note)"),
]
r = 5
for cat, item in items:
    ws.cell(r, 1, cat); ws.cell(r, 2, item)
    for col in (3, 4, 5): ws.cell(r, col, 0).number_format = '#,##0.00'
    ws.cell(r, 6, "")
    r += 1
ws.cell(r, 2, "TOTAL STARTUP COST").font = Font(bold=True)
for col in "CDE":
    ws[f"{col}{r}"] = f"=SUM({col}5:{col}{r-1})"; ws[f"{col}{r}"].font = Font(bold=True, color=TEAL)
    ws[f"{col}{r}"].number_format = '#,##0.00'
ws.cell(r+2, 1, "Contingency note: set the buffer line to cover the gap between your conservative and base totals plus at least one month of fixed costs.")
ws.cell(r+3, 1, "All figures are inputs you supply; no external pricing or market data is assumed.")
wb.save(OUT / "startup-budget-template.xlsx")

# ================================================================ 3. Cash flow forecast XLSX
wb = Workbook(); ws = wb.active; ws.title = "13 Week Cash"
xl_head(ws, "Cash Flow Forecast Template", "Rolling 13-week forecast: replace week 1 with actuals each week and add a new final week.", 16)
xl_widths(ws, [36] + [13] * 13 + [36])
ws["A4"] = "Row"
for i in range(13): ws.cell(4, 2 + i, f"W{i+1}")
ws.cell(4, 15, "Notes")
xl_table_header(ws, 4, ["Row"] + [f"W{i+1}" for i in range(13)] + ["Notes"])
rows = [
    ("Opening balance", "formula"), ("Receipts: invoices already issued", "input"),
    ("Receipts: probable new work", "input"), ("Other receipts", "input"),
    ("Total cash in", "=SUM"), ("Fixed costs (dated)", "input"),
    ("Variable costs (confirmed jobs)", "input"), ("Payroll / contractors", "input"),
    ("Tax / statutory payments", "input"), ("Planned purchases", "input"),
    ("Total cash out", "=SUM"), ("Net movement", "=IN-OUT"),
    ("Closing balance", "=OPEN+NET"),
]
r = 5
start = r
for label, kind in rows:
    ws.cell(r, 1, label)
    for c in range(2, 15):
        cell = ws.cell(r, c, 0); cell.number_format = '#,##0.00'
        cell.fill = PatternFill("solid", fgColor="FFFFFF" if kind == "input" else "F3F7F6")
    ws.cell(r, 15, "")
    r += 1
opening, in_start, in_end, out_start, out_end, total_in, total_out, net, closing = start, start+1, start+3, start+5, start+9, start+4, start+10, start+11, start+12
for col in range(2, 15):
    L = get_column_letter(col)
    ws.cell(total_in, col, f"=SUM({L}{in_start}:{L}{in_end})").number_format = '#,##0.00'
    ws.cell(total_out, col, f"=SUM({L}{out_start}:{L}{out_end})").number_format = '#,##0.00'
    ws.cell(net, col, f"={L}{total_in}-{L}{total_out}").number_format = '#,##0.00'
    ws.cell(closing, col, f"={L}{opening}+{L}{net}").number_format = '#,##0.00'
    if col > 2:
        P = get_column_letter(col - 1)
        ws.cell(opening, col, f"={P}{closing}").number_format = '#,##0.00'
for c in (total_in, total_out, net, closing):
    for col in range(1, 16): ws.cell(c, col).font = Font(bold=True, color=NAVY)
ws.cell(r + 1, 1, "Weekly review: replace estimates with bank actuals, list overdue invoices individually, and check four weeks ahead for a negative closing balance.")
wb.save(OUT / "cash-flow-forecast-template.xlsx")

# ================================================================ 4. Marketing plan DOCX
doc = Document(); docx_setup(doc)
docx_head(doc, "Marketing Plan Template", "A 90-day plan built on one segment, one offer and two channels")
doc.add_heading("1. Objective and baseline", level=1)
docx_table(doc, ["Item", "Your answer"], [
    ("One measurable 90-day objective", ""), ("Current enquiries per month (if known)", ""),
    ("Current conversion rate (if known)", ""), ("Time budget per week", ""),
])
doc.add_heading("2. Segment and message", level=1)
docx_table(doc, ["Prompt", "Your answer"], [
    ("Specific customer / role", ""), ("Problem in their own words", ""),
    ("Your one-sentence promise", ""), ("Proof you can point to", ""),
    ("Main objection and your honest answer", ""),
])
doc.add_heading("3. Two channels to test", level=1)
docx_table(doc, ["Channel", "Weekly actions", "Weekly time", "Cost", "Pass threshold (write before starting)"], [("", "", "", "", ""), ("", "", "", "", "")])
doc.add_heading("4. Content / outreach calendar", level=1)
docx_table(doc, ["Week", "Topic or audience", "Channel", "Offer / next step", "Owner", "Done?"], [("", "", "", "", "", ""), ("", "", "", "", "", "")])
doc.add_heading("5. Measurement log", level=1)
docx_table(doc, ["Week", "Enquiries", "Qualified", "Conversions", "Time spent", "Main objection heard"], [("", "", "", "", "", ""), ("", "", "", "", "", "")])
doc.add_heading("6. Decision rule", level=1)
doc.add_paragraph("Write down, before you start, what result would make you continue, change or stop each channel. "
                  "At week 12 compare the log against that rule and choose one action: double down, adjust the offer, or stop.")
doc.add_heading("7. Common mistakes to avoid", level=1)
for line in ["Choosing more than two channels before either works.",
             "Judging a channel on page views rather than qualified enquiries.",
             "Changing the offer and the channel in the same week (you cannot tell which caused the change).",
             "Publishing claims or prices you cannot support with evidence."]:
    doc.add_paragraph(line, style="List Bullet")
doc.save(OUT / "marketing-plan-template.docx")

# ================================================================ 5. Weekly planner PDF
pdf_path = OUT / "weekly-business-planner.pdf"
docp = SimpleDocTemplate(str(pdf_path), pagesize=A4, leftMargin=16*mm, rightMargin=16*mm,
                         topMargin=16*mm, bottomMargin=16*mm, title="Newsbrige Weekly Business Planner")
styles = getSampleStyleSheet()
h1 = ParagraphStyle("h1", parent=styles["Heading1"], fontSize=17, textColor=colors.HexColor("#"+NAVY), spaceAfter=6)
h2 = ParagraphStyle("h2", parent=styles["Heading2"], fontSize=11.5, textColor=colors.HexColor("#"+TEAL), spaceBefore=10, spaceAfter=4)
body = ParagraphStyle("body", parent=styles["Normal"], fontSize=9, leading=12)
story = [Paragraph("Weekly Business Planner", h1),
         Paragraph("Newsbrige — Practical Resources to Start, Run and Grow Your Business. "
                   "One page per week: keep the cadence short and the questions fixed.", body), Spacer(1, 6)]
story += [Paragraph("Week of: ____________________   Owner: ____________________", body), Spacer(1, 8)]
data = [["Daily (10 min)", "What is due today?", "Blocked / next action", "Done"]]
for d in ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"]:
    data.append([d, "", "", ""])
t = Table(data, colWidths=[32*mm, 66*mm, 66*mm, 14*mm], rowHeights=[9*mm]*6)
t.setStyle(TableStyle([("BACKGROUND",(0,0),(-1,0),colors.HexColor("#"+TEAL)),
                       ("TEXTCOLOR",(0,0),(-1,0),colors.white),
                       ("GRID",(0,0),(-1,-1),0.4,colors.HexColor("#B9C6D2")),
                       ("FONTSIZE",(0,0),(-1,-1),8.5),("VALIGN",(0,0),(-1,-1),"MIDDLE")]))
story += [Paragraph("Daily intake", h2), t, Spacer(1, 8)]
blocks = [("Cash (10 min)", "Invoices issued? Overdue? Bills due in 14 days? Unexpected charges?"),
          ("Delivery (10 min)", "Open orders, owner, promised date, at-risk orders and recovery step."),
          ("Communication (5 min)", "Status note to every customer with an open order."),
          ("Improvement (5 min)", "One repeat problem from the log → one new rule or checklist line.")]
data = [["Weekly review block", "Questions to answer"]] + [[a, b] for a, b in blocks]
t = Table(data, colWidths=[45*mm, 133*mm])
t.setStyle(TableStyle([("BACKGROUND",(0,0),(-1,0),colors.HexColor("#"+TEAL)),
                       ("TEXTCOLOR",(0,0),(-1,0),colors.white),
                       ("GRID",(0,0),(-1,-1),0.4,colors.HexColor("#B9C6D2")),
                       ("FONTSIZE",(0,0),(-1,-1),8.5),("VALIGN",(0,0),(-1,-1),"TOP")]))
story += [Paragraph("Weekly review (30 min, fixed slot)", h2), t, Spacer(1, 8)]
story += [Paragraph("Operations log", h2)]
data = [["Date", "Loop", "What happened", "Root cause", "Next action", "Due", "Closed"]] + [[""]*7 for _ in range(4)]
t = Table(data, colWidths=[18*mm, 20*mm, 38*mm, 30*mm, 38*mm, 18*mm, 16*mm])
t.setStyle(TableStyle([("BACKGROUND",(0,0),(-1,0),colors.HexColor("#"+TEAL)),
                       ("TEXTCOLOR",(0,0),(-1,0),colors.white),
                       ("GRID",(0,0),(-1,-1),0.4,colors.HexColor("#B9C6D2")),
                       ("FONTSIZE",(0,0),(-1,-1),7.5)]))
story += [t, Spacer(1, 8), Paragraph("End of week: what one change will make next week easier?", body),
          Paragraph("______________________________________________________________________________", body)]
docp.build(story)

# ================================================================ 6/7. CSV checklists
def csv_write(name, header, rows):
    with open(OUT / name, "w", newline="", encoding="utf-8") as f:
        w = csv.writer(f); w.writerow(header); w.writerows(rows)

csv_write("business-operations-checklist.csv",
          ["Area", "Check", "Owner", "Frequency", "Evidence", "Status", "Notes"], [
    ["Cash", "Issue invoices on delivery day", "Owner", "Daily", "Invoice log", "", ""],
    ["Cash", "Review overdue invoices and next follow-up", "Owner", "Weekly", "Cash block notes", "", ""],
    ["Cash", "Check bills due in next 14 days against balance", "Owner", "Weekly", "13-week forecast", "", ""],
    ["Cash", "Reconcile bank transactions to invoices/receipts", "Owner", "Monthly", "Reconciliation file", "", ""],
    ["Delivery", "Assign status to every open order", "Lead", "Daily", "Status list", "", ""],
    ["Delivery", "Review at-risk orders and recovery step", "Lead", "Weekly", "Operations log", "", ""],
    ["Delivery", "Time five deliveries and compare to estimate", "Lead", "Monthly", "Time log", "", ""],
    ["Communication", "Send status note to every open-order customer", "Lead", "Weekly", "Sent folder", "", ""],
    ["Customer", "Log verbatim objections and complaints", "Owner", "Weekly", "Operations log", "", ""],
    ["Suppliers", "Review recurring subscriptions and supplier due dates", "Owner", "Monthly", "Statement", "", ""],
    ["Improvement", "Close one repeated exception with a written rule", "Owner", "Weekly", "Operations log", "", ""],
    ["Capacity", "Record orders handled per week at acceptable quality", "Owner", "Quarterly", "Delivery log", "", ""],
])
csv_write("employee-onboarding-checklist.csv",
          ["Phase", "Task", "Owner", "Due", "Evidence", "Status", "Notes"], [
    ["Before day 1", "Confirm role, scope and first-week outcomes in writing", "Manager", "Day -5", "Offer / role note", "", ""],
    ["Before day 1", "Prepare equipment and access list", "Ops", "Day -3", "Access checklist", "", ""],
    ["Before day 1", "Create accounts and permissions (least privilege)", "Ops", "Day -2", "Account list", "", ""],
    ["Before day 1", "Share first-day schedule, location and contact", "Manager", "Day -1", "Email", "", ""],
    ["Day 1", "Walk through the operating checklist and status vocabulary", "Manager", "Day 1", "Ops checklist", "", ""],
    ["Day 1", "Explain how customers are communicated with", "Manager", "Day 1", "Example note", "", ""],
    ["Week 1", "Shadow one full delivery from order to invoice", "Buddy", "Week 1", "Delivery log", "", ""],
    ["Week 1", "Read the SOPs relevant to the role and note gaps", "New hire", "Week 1", "SOP notes", "", ""],
    ["Week 1", "Complete one supervised task from the checklist", "Buddy", "Week 1", "Task record", "", ""],
    ["Week 2", "Own one small process end to end", "Manager", "Week 2", "Order record", "", ""],
    ["Day 30", "Review what was unclear and update the checklist", "Manager", "Day 30", "Updated file", "", ""],
])

# ================================================================ manifest
manifest = [
    {"slug": "business-plan-template", "file": "business-plan-template.docx", "name": "Business Plan Template.docx", "type": "DOCX"},
    {"slug": "startup-budget-template", "file": "startup-budget-template.xlsx", "name": "Startup Budget Template.xlsx", "type": "XLSX"},
    {"slug": "cash-flow-forecast-template", "file": "cash-flow-forecast-template.xlsx", "name": "Cash Flow Forecast Template.xlsx", "type": "XLSX"},
    {"slug": "marketing-plan-template", "file": "marketing-plan-template.docx", "name": "Marketing Plan Template.docx", "type": "DOCX"},
    {"slug": "weekly-business-planner", "file": "weekly-business-planner.pdf", "name": "Weekly Business Planner.pdf", "type": "PDF"},
    {"slug": "business-operations-checklist", "file": "business-operations-checklist.csv", "name": "Business Operations Checklist.csv", "type": "CSV"},
    {"slug": "employee-onboarding-checklist", "file": "employee-onboarding-checklist.csv", "name": "Employee Onboarding Checklist.csv", "type": "CSV"},
]
(ROOT / "content" / "templates" / "manifest.json").write_text(json.dumps(manifest, indent=2) + "\n")
print("Generated", len(manifest), "template files:")
for f in sorted(OUT.iterdir()):
    print(" ", f.name, f.stat().st_size, "bytes")
