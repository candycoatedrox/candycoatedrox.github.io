/* CANVAS */

function clearCanvas(canvas, ctx) {
    const r = getCanvasRect(canvas);
    const w = r.width, h = r.height;
    ctx.clearRect(0, 0, w, h);
}

function getCanvasRect(canvas) {
    const r = canvas.getBoundingClientRect();
    const rect = {
        top: r.top,
        bottom: r.bottom,
        left: r.left,
        right: r.right,
        width: r.width - BORDERWIDTH*2,
        height: r.height - BORDERWIDTH*2
    };
    return rect;
}

/* COLORS */

function getColorAtOpacity(color, alpha = 0.5) {
    if (alpha < 0) {
        alpha = 0;
    } else if (alpha > 1) {
        alpha = 1;
    }

    if (color.startsWith("#")) { // hex code
        const alphaHex = Math.round(alpha * 255);
        return color.substring(0,7) + alphaHex.toString(16);
    } else if (color.startsWith("rgba(")) { // rgba
        let valStr = color.slice(5,-1);
        let vals = valStr.split(",");
        return `rgba(${vals[0]},${vals[1]},${vals[2]},${alpha})`;
    } else if (color.startsWith('rgb(')) { // rgb
        let valStr = color.slice(4,-1);
        let vals = valStr.split(",");
        return `rgba(${vals[0]},${vals[1]},${vals[2]},${alpha})`;
    } else {
        return color;
    }
}

/* DRAW FUNCTIONS */

function drawPoint(ctx, x,y, color = TYPECOLOR, radius = POINTRADIUS) {
    ctx.fillStyle = color;
    ctx.beginPath();
    ctx.arc(x, y, radius, 0, 2*Math.PI);
    ctx.fill();
}

function drawPoints(ctx, pts, color = TYPECOLOR, radius = POINTRADIUS) {
    pts.forEach(p => drawPoint(ctx, p.x, p.y, color, radius));
}

function drawCircle(ctx, x,y, radius, color = AXISCOLOR) {
    ctx.strokeStyle = color;
    ctx.beginPath();
    ctx.arc(x, y, radius, 0, 2*Math.PI);
    ctx.stroke();
}

function drawPointLabel(ctx, x,y, lab, above = true, radius = POINTRADIUS, font = LABELFONT) {
    ctx.textAlign = "center";
    ctx.fillStyle = LABELCOLOR;
    ctx.font = font;
    let labelY = above ? y-radius-3 : y+radius+14;
    ctx.fillText(lab, x, labelY);
}

function drawPointLabels(ctx, pts, labs, positions = [], radius = POINTRADIUS, font = LABELFONT) {
    if (positions.length == 0) positions = pts.map(() => true);
    pts.forEach((p,i) => drawPointLabel(ctx, p.x, p.y, labs[i], positions[i], radius, font));
}

function drawPointsWithLabels(ctx, pts, labs, positions = [], color = TYPECOLOR, radius = POINTRADIUS, font = LABELFONT) {
    drawPoints(ctx, pts, color, radius);
    drawPointLabels(ctx, pts, labs, positions, radius, font);
}

function drawLine(ctx, startX, startY, endX, endY, color = TYPECOLOR) {
    ctx.strokeStyle = color;
    ctx.beginPath();
    ctx.moveTo(startX, startY);
    ctx.lineTo(endX, endY);
    ctx.stroke();
}

function drawLineFromPoints(ctx, start, end, color = TYPECOLOR) {
    ctx.strokeStyle = color;
    ctx.beginPath();
    ctx.moveTo(start.x, start.y);
    ctx.lineTo(end.x, end.y);
    ctx.stroke();
}

function drawPolygon(ctx, pts, outlineColor = TYPECOLOR, fillColor = TYPEACCENT) {
    ctx.strokeStyle = getColorAtOpacity(outlineColor);
    ctx.fillStyle = getColorAtOpacity(fillColor);
    ctx.beginPath();

    let pStart = pts[pts.length-1];
    ctx.moveTo(pStart.x, pStart.y);
    for (let i = 0; i < pts.length; i++) {
        let p = pts[i];
        ctx.lineTo(p.x, p.y);
    }
    ctx.fill();
    ctx.stroke();
}