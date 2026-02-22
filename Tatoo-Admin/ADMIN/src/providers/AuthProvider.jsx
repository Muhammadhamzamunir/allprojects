/* eslint-disable react/prop-types */
import { useEffect, useState } from "react";

import { getAdminDetail } from "../apis";
import AuthContext from "../contexts/AuthContext";
import toast from "react-hot-toast";

const AuthProvider = ({ children }) => {
    const [authUser, setAuthUser] = useState({
        loading: true,
        auth: null,
        user: {},
    });

    const validateUserLogin = async () => {
        try {
            // localStorage.setItem("loggedIn_admin_id",1);
            if (!localStorage.getItem("loggedIn_admin_id"))
                throw new Error("You are not logged in");
            const adminId = localStorage.getItem("loggedIn_admin_id")

            const { data } = await getAdminDetail(adminId);

            if (!data.status) throw new toast.error(data.message);

            setAuthUser({
                ...authUser,
                loading: false,
                auth: true,
                user: data.admin,
            });

        } catch (err) {
            setAuthUser({ ...authUser, loading: false, auth: false });
        }
    };

    useEffect(() => {
        validateUserLogin();

        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    return (
        <AuthContext.Provider value={{ authUser, setAuthUser }}>
            {children}
        </AuthContext.Provider>
    );
};

export default AuthProvider;
