export type Course = {
    id: number;
    title: string;
    monthly_price: string;
};

export type Subject = {
    id: number;
    name: string;
    description: string | null;
    courses_count: number;
    courses: Course[];
};
