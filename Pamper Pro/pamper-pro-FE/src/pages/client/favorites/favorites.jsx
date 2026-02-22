import { HeartSimple as HeartIcon } from "../../../components/svgIcons/heart";
import { useGetFavoritesQuery } from "../../../store/api/client/favorites";
import { useSelector } from "react-redux";
import { selectCurrentUser } from "../../../store/slices/authSlice";
import Loader from "../../../modules/atoms/loader";
import DashboardProfessionalCard from "../../../modules/molecules/dashboardProfessionalCard";
import { useNavigate } from "react-router-dom";

export default function Favorites() {
    const navigate = useNavigate();
    const user = useSelector(selectCurrentUser);
    const { data: favorites, isLoading, error } = useGetFavoritesQuery(user?._id, {
        skip: !user?._id,
    });

    if (isLoading) {
        return (
            <div className="flex justify-center items-center py-10">
                <Loader size={48} color="#004C4C" />
            </div>
        );
    }

    const favoritesList = favorites?.data?.favorites || [];

    return (
        <div className="w-full">
            <div className="flex items-center gap-2 mb-6">
                <HeartIcon className="w-[22px] h-[22px] text-[#AD971F]" />
                <h1 className="text-[20px] font-medium text-[#172736] font-outfit tracking-[-0.72px]">
                    Favorites
                </h1>
            </div>
            {favoritesList.length > 0 ? (
                <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
                    {favoritesList.map((professional) => (
                        <div key={professional._id}>
                            <DashboardProfessionalCard
                                professional={professional}
                                onCardClick={() => navigate(`/client/professionals/${professional._id}`)}
                            />
                        </div>
                    ))}
                </div>
            ) : (
                <div className="flex justify-center items-center py-10">
                    <p className="text-[#172736] font-medium text-[20px] font-outfit tracking-[-0.72px]">
                        No favorites found
                    </p>
                </div>
            )}
        </div>
    );
}