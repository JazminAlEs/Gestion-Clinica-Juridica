export const colors = {
    Maroon: '#800000',
    FlagRed: '#cb0017',
    LightCoral: '#d67777',
    Platinum: '#f3f4f6',
    PowderBlue: '#a0c1d1',
    SteelAzure: '#20467b',
    JetBlack: '#1f2937'
};

// Gradientes opcionales para charts
export const gradients = (ctx, chartArea) => {
    if (!chartArea) return null;

    const createRadial = (colorStart, colorEnd) => {
        const gradient = ctx.createRadialGradient(
            chartArea.width / 2, chartArea.height / 2, 0,
            chartArea.width / 2, chartArea.height / 2, chartArea.width / 2
        );
        gradient.addColorStop(0, colorStart);
        gradient.addColorStop(1, colorEnd);
        return gradient;
    };

    return [
        createRadial('rgba(128,0,0,0.9)', 'rgba(128,0,0,0.5)'),       // Maroon
        createRadial('rgba(32,70,123,0.9)', 'rgba(32,70,123,0.5)'),   // Steel Azure
        createRadial('rgba(203,0,23,0.9)', 'rgba(203,0,23,0.5)')      // Flag Red
    ];
};
