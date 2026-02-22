function CustomStarRating({ rating, size = 20 }) {
    const stars = [];
    for (let i = 1; i <= 5; i++) {
        let fill = 0;
        if (rating >= i) fill = 1;
        else if (rating > i - 1) fill = rating - (i - 1);
        stars.push(
            <svg key={i} width={size} height={size} viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke="#FDC700" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
                <clipPath id={`clip-${i}`}>
                    <rect width={24 * fill} height="24" />
                </clipPath>
                <path clipPath={`url(#clip-${i})`} d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="#FDC700" />
            </svg>
        );
    }
    return <div className="flex">{stars}</div>;
}

export default CustomStarRating;