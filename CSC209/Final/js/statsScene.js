/* POSITION CALCULATIONS */

function getAnglesAroundCircle(n) {
    let angles = [];
    let increment = (2*Math.PI)/n;
    for (let i = 0; i < n; i++) {
        angles.push(i*increment);
    }
    return angles;
}

function getCoordinatesFromRadiusAngle(r, angle, xOffset = 0, yOffset = 0) {
    let coords = {
        x: Math.floor(r*Math.cos(angle)) + xOffset,
        y: Math.floor(r*Math.sin(angle)) + yOffset
    };
    return coords;
}

function getCoordinatesFromStats(stats, angles, cx,cy) {
    return (stats.map((stat,i) => {
        let r = MAXSTATSRADIUS * (stat/MAXSTATVALUE);
        return getCoordinatesFromRadiusAngle(r, angles[i], cx,cy);
    }));
}

function getEdgesOfCanvasFromAngleAndPoint(angle, x,y, canvasRect) {
    const w = canvasRect.width, h = canvasRect.height;

    const slopeX = 20*Math.cos(angle), slopeY = 20*Math.sin(angle);
    if (slopeX == 0 || Math.abs(slopeX) < 0.001) {
        return [{x:x, y:0}, {x:x, y:h}];
    } else if (slopeY == 0 || Math.abs(slopeY) < 0.001) {
        return [{x:0, y:y}, {x:w, y:y}];
    } else {
        const slope = slopeY/slopeX;
        let xIntercept = Math.floor(y - slope*x);
        let rightEdgeY = Math.floor(slope*w + xIntercept);

        const slopeInverse = 1/slope;
        let yIntercept = Math.floor(x - slopeInverse*y);
        let bottomEdgeX = Math.floor(slopeInverse*h + yIntercept);

        let edgePoints = [];
        if (slope > 0) {
            // looking for xIntercept/yIntercept and rightEdgeY/bottomEdgeX

            if (xIntercept >= 0 && xIntercept <= h) {
                edgePoints.push({x: 0, y: xIntercept});
            } else {
                edgePoints.push({x: yIntercept, y: 0});
            }

            if (rightEdgeY >= 0 && rightEdgeY <= h) {
                edgePoints.push({x: w, y: rightEdgeY});
            } else {
                edgePoints.push({x: bottomEdgeX, y: h});
            }
        } else {
            // looking for xIntercept/bottomEdgeX and rightEdgeY/yIntercept

            if (xIntercept >= 0 && xIntercept <= h) {
                edgePoints.push({x: 0, y: xIntercept});
            } else {
                edgePoints.push({x: bottomEdgeX, y: h});
            }

            if (rightEdgeY >= 0 && rightEdgeY <= h) {
                edgePoints.push({x: w, y: rightEdgeY});
            } else {
                edgePoints.push({x: yIntercept, y: 0});
            }
        }

        return edgePoints;
    }
}

function getEdgesOfCanvasFromAnglesAndPoint(angles, x,y, canvasRect) {
    return angles.map(angle => getEdgesOfCanvasFromAngleAndPoint(angle, x,y, canvasRect));
}

/* SCENE COMPONENTS */

function drawStatsAxes(canvasRect, ctx, cx,cy, angles) {
    let rIncrement = MAXSTATSRADIUS/AXISCIRCLES;
    for (let i = 0; i < AXISCIRCLES; i++) {
        drawCircle(ctx, cx,cy, MAXSTATSRADIUS - i*rIncrement);
    }

    const canvasEdges = getEdgesOfCanvasFromAnglesAndPoint(angles, cx,cy, canvasRect);
    for (let i = 0; i < angles.length/2; i++) {
        let edgePoints = canvasEdges[i];
        drawLineFromPoints(ctx, edgePoints[0], edgePoints[1], AXISCOLOR);
    }
}

function drawStats(ctx, stats, angles, cx,cy) {
    const statCoords = getCoordinatesFromStats(stats, angles, cx,cy);
    const statLabels = stats.map((s,i) => STATNAMES[i] + ': ' + s);
    const labelPositions = statCoords.map(p => p.y <= cy);

    drawPolygon(ctx, statCoords);
    drawPointsWithLabels(ctx, statCoords, statLabels, labelPositions);
}

/* SCENES */

function drawStatsScene(canvas, ctx, stats) {
    clearCanvas(canvas, ctx);

    const r = getCanvasRect(canvas);
    const w = r.width, h = r.height;
    const cx = w/2, cy = h/2;

    ctx.lineWidth = LINEWIDTH;

    const statAngles = getAnglesAroundCircle(6);
    drawStatsAxes(r, ctx, cx,cy, statAngles);
    drawStats(ctx, stats, statAngles, cx,cy);
}