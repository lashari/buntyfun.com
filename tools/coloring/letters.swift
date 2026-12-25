// swift tools/coloring/letters.swift > tools/coloring/letters.json   (Mac only; the letters come from ColoringPages.php)
import CoreText
import Foundation
let src = try! String(contentsOfFile: "app/Content/ColoringPages.php", encoding: .utf8)
let block = src.components(separatedBy: "LETTERS = [")[1].components(separatedBy: "];")[0]
let rx = try! NSRegularExpression(pattern: "\\['([^']+)', '([^']+)', '[^']+', '[^']+'\\]")
func contours(_ s: String, box: CGRect, maxScale: CGFloat, fat: CGFloat) -> [String] {
    let font = CTFontCreateWithName("NotoNastaliqUrdu-Bold" as CFString, 200, nil)
    precondition((CTFontCopyPostScriptName(font) as String).hasPrefix("NotoNastaliq"))
    let line = CTLineCreateWithAttributedString(NSAttributedString(string: s, attributes: [NSAttributedString.Key(kCTFontAttributeName as String): font]))
    let all = CGMutablePath()
    for run in CTLineGetGlyphRuns(line) as! [CTRun] {
        let n = CTRunGetGlyphCount(run); var g = [CGGlyph](repeating: 0, count: n), p = [CGPoint](repeating: .zero, count: n)
        CTRunGetGlyphs(run, CFRange(location: 0, length: 0), &g); CTRunGetPositions(run, CFRange(location: 0, length: 0), &p)
        let f = (CTRunGetAttributes(run) as NSDictionary)[kCTFontAttributeName] as! CTFont
        for i in 0..<n { if let q = CTFontCreatePathForGlyph(f, g[i], nil) { all.addPath(q, transform: CGAffineTransform(translationX: p[i].x, y: p[i].y)) } }
    }
    let base = all.normalized(using: .winding)
    let fatter = base.union(base.copy(strokingWithWidth: fat, lineCap: .round, lineJoin: .round, miterLimit: 2), using: .winding)   // room to color
    let b = fatter.boundingBoxOfPath, k = min(box.width / b.width, box.height / b.height, maxScale)
    var t = CGAffineTransform(a: k, b: 0, c: 0, d: -k, tx: box.midX - b.midX * k, ty: box.midY + b.midY * k)
    let u = fatter.copy(using: &t)!
    return u.componentsSeparated(using: .evenOdd).sorted { $0.boundingBoxOfPath.width * $0.boundingBoxOfPath.height > $1.boundingBoxOfPath.width * $1.boundingBoxOfPath.height }.map { q in
        var d = ""; let f = { (v: CGPoint) in String(format: "%.1f %.1f", v.x, v.y) }
        q.applyWithBlock { e in let p = e.pointee.points
            switch e.pointee.type { case .moveToPoint: d += "M" + f(p[0]); case .addLineToPoint: d += "L" + f(p[0]); case .addQuadCurveToPoint: d += "Q" + f(p[0]) + " " + f(p[1])
            case .addCurveToPoint: d += "C" + f(p[0]) + " " + f(p[1]) + " " + f(p[2]); default: d += "Z" } }
        return d }
}
var out: [[[String]]] = []
for m in rx.matches(in: block, range: NSRange(block.startIndex..., in: block)) {
    let a = String(block[Range(m.range(at: 1), in: block)!]), w = String(block[Range(m.range(at: 2), in: block)!])
    out.append([contours(a, box: CGRect(x: 170, y: 170, width: 460, height: 500), maxScale: 4.2, fat: 9), contours(w, box: CGRect(x: 190, y: 745, width: 420, height: 140), maxScale: 1.7, fat: 4)])
}
print(String(data: try! JSONSerialization.data(withJSONObject: out), encoding: .utf8)!)
