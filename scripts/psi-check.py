#!/usr/bin/env python3
"""Health + mobile Lighthouse for home + 5 inner pages. Usage: python3 scripts/psi-check.py a1"""
import json, os, subprocess, sys, time, urllib.request

PAGES = [
    ("home", "https://www.neamob.com/", ["hero-section", "site-header"]),
    ("bi", "https://www.neamob.com/business-intelligence/", ["bi-hero", "What sets us apart"]),
    ("about", "https://www.neamob.com/about-us/", ["site-header"]),
    ("cases", "https://www.neamob.com/case-studies/", ["site-header"]),
    ("blog", "https://www.neamob.com/blog/", ["site-header"]),
    ("media", "https://www.neamob.com/services/media-campaigns/", ["site-header"]),
]

LABEL = sys.argv[1] if len(sys.argv) > 1 else "check"
ROOT = os.path.join(os.path.dirname(__file__), "..", "_tmp_psi")
os.makedirs(ROOT, exist_ok=True)
out_dir = os.path.join("/tmp/neamob-psi", LABEL)
os.makedirs(out_dir, exist_ok=True)

rows = []
print(f"=== HEALTH {LABEL} ===")
for name, url, marks in PAGES:
    req = urllib.request.Request(url, headers={"User-Agent": "NeaMob-PSI-check", "Cache-Control": "no-cache"})
    t0 = time.time()
    with urllib.request.urlopen(req, timeout=40) as r:
        html = r.read().decode("utf-8", "replace")
        status = r.status
        elapsed = time.time() - t0
    ok = all(m.lower() in html.lower() for m in marks)
    print(f"{name:6} HTTP {status} t={elapsed:.2f}s marks={ok}")
    if status != 200 or not ok:
        raise SystemExit(f"HEALTH FAIL {name}")
    rows.append({"name": name, "url": url, "http": status, "ttfb_curl": round(elapsed, 2), "marks": ok})

print(f"\n=== LIGHTHOUSE MOBILE {LABEL} ===")
for i, (name, url, _marks) in enumerate(PAGES):
    path = os.path.join(out_dir, f"lh-{name}-mobile.json")
    cmd = [
        "npx", "--yes", "lighthouse", url,
        "--form-factor=mobile",
        "--only-categories=performance",
        "--throttling-method=simulate",
        "--chrome-flags=--headless=new --no-sandbox --disable-gpu",
        "--output=json",
        f"--output-path={path}",
        "--quiet",
    ]
    print(f"LH {name} ...", flush=True)
    subprocess.check_call(cmd)
    d = json.load(open(path))
    a = d["audits"]
    rec = {
        "perf": round(d["categories"]["performance"]["score"] * 100),
        "fcp": a["first-contentful-paint"].get("displayValue"),
        "lcp": a["largest-contentful-paint"].get("displayValue"),
        "tbt": a["total-blocking-time"].get("displayValue"),
        "cls": a["cumulative-layout-shift"].get("displayValue"),
        "si": a["speed-index"].get("displayValue"),
        "ttfb": a.get("server-response-time", {}).get("displayValue"),
    }
    print(f"  {name}: {rec['perf']}  LCP={rec['lcp']} FCP={rec['fcp']} TBT={rec['tbt']} CLS={rec['cls']} TTFB={rec['ttfb']}")
    rows[i].update(rec)

out = os.path.join(ROOT, f"{LABEL}.json")
json.dump(rows, open(out, "w"), indent=2)
print(f"\nWROTE {out}")
