import { PageLoader } from "../../components";

const Home = () => {
  return (
    <div className="h-screen flex justify-center items-center bg-white-A700 flex-col w-screen">
      <h1 className="text-primary mb-4">Tattoo Admin</h1>
      <PageLoader />
    </div>
  );
};

export default Home;
