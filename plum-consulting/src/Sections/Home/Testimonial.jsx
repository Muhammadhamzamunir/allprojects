import Title from "../../Components/Title";
import Carousel from "react-multi-carousel";
import "react-multi-carousel/lib/styles.css";
import CustomStarRating from "../../Components/CustomStarRating";
import { testimonials } from "../../Components/data/testimonials";
export default function testimonial() {
    const data = {
        rating: 4.6,
        count: 12452
    }

    const responsive = {
        desktop: {
            breakpoint: { max: 3000, min: 1024 },
            items: 3,
            slidesToSlide: 1
        },
        tablet: {
            breakpoint: { max: 1024, min: 464 },
            items: 2,
            slidesToSlide: 1
        },
        mobile: {
            breakpoint: { max: 464, min: 0 },
            items: 1,
            slidesToSlide: 1
        }
    };

    return (
        <section className="px-4 py-12 md:p-10 lg:py-20 lg:px-[75px]">
            <div className="flex items-center md:justify-start justify-center mb-4 ">
                <CustomStarRating rating={data.rating} size={17} />
                <span className="ml-2 text-[18px] font-bold text-black ">{data.rating}</span>
                <span className="ml-2 text-[18px] text-[#6A7282] ">{data.count.toLocaleString()} reviews</span>
            </div>
            <div className="pb-6 ">
                <Title text="What Our Clients Say" />
            </div>
            <div className="lg:px-3">
                <Carousel
                    responsive={responsive}
                    infinite={true}
                    autoPlay={false}
                    keyBoardControl={true}
                    containerClass="mt-8"
                    itemClass="px-2"
                >
                    {testimonials.map((testimonial, index) => (
                        <div key={index} className="bg-white rounded-3xl my-2 lg:px-6 shadow-md p-8 relative max-h-full h-full">
                            <p className="text-gray-600 mb-4">
                                {testimonial.review}

                            </p>
                            <div className="flex items-center max-h-full">
                                <img
                                    src={testimonial.image}
                                    alt={testimonial.name}
                                    className="w-12 h-12 object-cover rounded-full mr-3"
                                />
                                <div>
                                    <h4 className="font-bold text-black">{testimonial.name}</h4>
                                    <p className="text-sm text-gray-500">{testimonial.company}, {testimonial.position}</p>
                                </div>
                            </div>
                        </div>
                    ))}
                </Carousel>
            </div>
        </section>
    );
}
