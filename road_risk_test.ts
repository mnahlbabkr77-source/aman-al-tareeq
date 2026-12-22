const riskLevel: string = "High";

function checkRisk(level: string): void {

    if (level === "High") {
        console.log("Dangerous Road");
    } else {
        console.log("Safe Road");
    }
}

function calculateDistance(distance: number): number {
    return distance;
}

checkRisk(riskLevel);