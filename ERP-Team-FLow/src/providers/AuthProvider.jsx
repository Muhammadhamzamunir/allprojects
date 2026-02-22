/* eslint-disable react/prop-types */
import { useEffect, useState } from "react";

import { getUserDetail } from "../apis";
import AuthContext from "../contexts/AuthContext";

const AuthProvider = ({ children }) => {
    const [authUser, setAuthUser] = useState({
        loading: true,
        auth: null,
        user: {},
    });

    const validateUserLogin = async () => {
        try {
           
            if (!localStorage.getItem("loggedIn_user_id"))
                throw new Error("You are not logged in");
            const userId = localStorage.getItem("loggedIn_user_id")
            const { data } = await getUserDetail(userId);
            if (!data.status) throw new Error(data.message);

            setAuthUser({
                ...authUser,
                loading: false,
                auth: true,
                user: data.team,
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
